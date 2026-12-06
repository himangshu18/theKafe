<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Combo extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'kind',
        'image_path',
        'is_active',
        'starts_at',
        'ends_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(ComboGroup::class)->orderBy('sort_order');
    }

    /**
     * Compute the aggregate food classification from constituent items.
     *
     * @return array{classification: string|null, types: list<string>}
     */
    public function foodTypeSummary(): array
    {
        $groups = $this->relationLoaded('groups')
            ? $this->groups
            : $this->groups()->with('eligibleItems')->get();

        $types = $groups
            ->flatMap(fn (ComboGroup $group) => $group->eligibleItems)
            ->map(fn (MenuItem $item): string => MenuItem::normalizeFoodType($item->food_type))
            ->unique()
            ->values()
            ->all();

        if ($types === []) {
            return [
                'classification' => null,
                'types' => [],
            ];
        }

        return [
            'classification' => count($types) === 1 ? $types[0] : 'mixed',
            'types' => $types,
        ];
    }

    public function isAvailableAt(?Carbon $dateTime = null): bool
    {
        $dateTime ??= now();

        return $this->is_active
            && (! $this->starts_at || $dateTime->gte($this->starts_at))
            && (! $this->ends_at || $dateTime->lte($this->ends_at));
    }
}
