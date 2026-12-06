<?php

namespace App\Models;

use App\Services\GalleryImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class MenuItem extends Model
{
    use SoftDeletes;

    /**
     * @var array<string, array{label: string, short: string, bg: string, text: string}>
     */
    public const FOOD_TYPES = [
        'veg' => [
            'label' => 'Vegetarian',
            'short' => 'VEG',
            'bg' => '#DCFCE7',
            'text' => '#15803D',
        ],
        'non_veg' => [
            'label' => 'Non-Vegetarian',
            'short' => 'NON-VEG',
            'bg' => '#FEE2E2',
            'text' => '#B91C1C',
        ],
        'egg' => [
            'label' => 'Egg',
            'short' => 'EGG',
            'bg' => '#FEF3C7',
            'text' => '#B45309',
        ],
    ];

    protected $fillable = [
        'menu_category_id',
        'name',
        'description',
        'price',
        'food_type',
        'preparation_minutes',
        'available_from',
        'available_until',
        'image_path',
        'is_available',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'available_from' => 'datetime',
            'available_until' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(MenuItemImage::class)->orderBy('sort_order');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(MenuVariation::class)->orderBy('sort_order');
    }

    public function addonGroups(): BelongsToMany
    {
        return $this->belongsToMany(AddonGroup::class, 'menu_item_addon_group')->orderBy('sort_order');
    }

    public function availabilitySchedules(): HasMany
    {
        return $this->hasMany(MenuAvailabilitySchedule::class);
    }

    public function todaySpecials(): HasMany
    {
        return $this->hasMany(TodaySpecial::class);
    }

    public function offers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class, 'offer_menu_item');
    }

    public function imageUrl(): ?string
    {
        $imagePath = $this->relationLoaded('images')
            ? $this->images->first()?->image_path ?? $this->image_path
            : $this->image_path;

        if (! $imagePath) {
            return null;
        }

        return asset('storage/'.ltrim($imagePath, '/'));
    }

    /**
     * @return array{
     *     fallback: string,
     *     srcset: ?string,
     *     webp_srcset: ?string,
     *     avif_srcset: ?string,
     *     width: ?int,
     *     height: ?int
     * }
     */
    public function pictureSources(): array
    {
        $imagePath = $this->relationLoaded('images')
            ? $this->images->first()?->image_path ?? $this->image_path
            : $this->image_path;

        return app(GalleryImageService::class)->resolvePictureData($imagePath);
    }

    public static function normalizeFoodType(?string $foodType): string
    {
        return match (strtolower((string) $foodType)) {
            'non_veg', 'non-veg', 'nonveg', 'chicken', 'meat', 'fish', 'mutton' => 'non_veg',
            'egg' => 'egg',
            default => 'veg',
        };
    }

    public function normalizedFoodType(): string
    {
        return self::normalizeFoodType($this->food_type);
    }

    public function isAvailableAt(?Carbon $dateTime = null): bool
    {
        $dateTime ??= now();

        if (! $this->is_available) {
            return false;
        }

        if ($this->available_from && $dateTime->lt($this->available_from)) {
            return false;
        }

        if ($this->available_until && $dateTime->gt($this->available_until)) {
            return false;
        }

        $schedules = $this->availabilitySchedules
            ->where('day_of_week', $dateTime->dayOfWeek)
            ->where('is_available', true);

        if ($this->availabilitySchedules->isEmpty()) {
            return true;
        }

        $currentTime = $dateTime->format('H:i:s');

        return $schedules->contains(
            fn (MenuAvailabilitySchedule $schedule): bool => $schedule->starts_at <= $currentTime
                && $schedule->ends_at >= $currentTime
        );
    }
}
