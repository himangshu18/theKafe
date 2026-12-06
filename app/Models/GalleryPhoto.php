<?php

namespace App\Models;

use App\Services\GalleryImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    public const CATEGORIES = [
        'Storefront',
        'Interior',
        'Seating',
        'Decor',
        'Ambience',
        'Food & Moments',
    ];

    protected $fillable = [
        'title',
        'caption',
        'alt_text',
        'category',
        'image_path',
        'width',
        'height',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return app(GalleryImageService::class)->publicUrl($this->image_path);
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
        return app(GalleryImageService::class)->resolvePictureData(
            $this->image_path,
            $this->width,
            $this->height,
        );
    }
}
