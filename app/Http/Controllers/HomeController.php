<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use App\Models\GalleryPhoto;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Services\GalleryImageService;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(GalleryImageService $imageService): View
    {
        $featuredItems = MenuItem::query()
            ->where('is_available', true)
            ->where('is_featured', true)
            ->with(['category', 'images'])
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $galleryPhotos = GalleryPhoto::query()
            ->active()
            ->ordered()
            ->get();

        $heroVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-bar-counter-seating.jpg'))
                ? 'images/gallery/the-kafe-bar-counter-seating.jpg'
                : 'images/cafe-22.jpeg'
        );

        $aboutNeonVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-neon-logo-mascot.jpg'))
                ? 'images/gallery/the-kafe-neon-logo-mascot.jpg'
                : 'images/cafe-111.jpeg'
        );

        $aboutDecorVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-pink-wall-bougainvillea.jpg'))
                ? 'images/gallery/the-kafe-pink-wall-bougainvillea.jpg'
                : 'images/cafe-444.jpeg'
        );

        $celebrationCupcake = $imageService->resolvePictureData(
            Storage::disk('public')->exists('menu/cupcake.jpg')
                ? 'menu/cupcake.jpg'
                : (is_file(public_path('images/gallery/the-kafe-pink-wall-bougainvillea.jpg'))
                    ? 'images/gallery/the-kafe-pink-wall-bougainvillea.jpg'
                    : 'images/cafe-444.jpeg')
        );

        $preferredMoodPaths = [
            'images/gallery/the-kafe-pink-seating-interior.jpg',
            'images/gallery/the-kafe-floral-window-table.jpg',
            'images/gallery/the-kafe-pink-wall-bougainvillea.jpg',
            'images/gallery/the-kafe-storefront-night.jpg',
        ];
        $moodByPath = $galleryPhotos->keyBy('image_path');
        $moodPhotos = collect($preferredMoodPaths)
            ->map(fn (string $path) => $moodByPath->get($path))
            ->filter()
            ->values();
        if ($moodPhotos->count() < 4) {
            $existingIds = $moodPhotos->pluck('id')->all();
            $moodPhotos = $moodPhotos->concat(
                $galleryPhotos->reject(fn (GalleryPhoto $photo): bool => in_array($photo->id, $existingIds, true))
            )->take(4)->values();
        }

        return view('home', compact(
            'featuredItems',
            'galleryPhotos',
            'moodPhotos',
            'heroVisual',
            'aboutNeonVisual',
            'aboutDecorVisual',
            'celebrationCupcake',
        ));
    }

    public function about(GalleryImageService $imageService): View
    {
        $categoriesCount = MenuCategory::query()
            ->where('is_active', true)
            ->count();

        $menuItemsCount = MenuItem::query()
            ->where('is_available', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->count();

        $combosCount = Combo::query()
            ->where('is_active', true)
            ->count();

        $storefrontVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-storefront-night.jpg'))
                ? 'images/gallery/the-kafe-storefront-night.jpg'
                : 'images/cafe-1.jpeg'
        );

        $neonVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-neon-logo-mascot.jpg'))
                ? 'images/gallery/the-kafe-neon-logo-mascot.jpg'
                : 'images/cafe-111.jpeg'
        );

        $seatingVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-pink-seating-interior.jpg'))
                ? 'images/gallery/the-kafe-pink-seating-interior.jpg'
                : 'images/cafe-123.jpeg'
        );

        $decorVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-pink-wall-bougainvillea.jpg'))
                ? 'images/gallery/the-kafe-pink-wall-bougainvillea.jpg'
                : 'images/cafe-444.jpeg'
        );

        $windowTableVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-floral-window-table.jpg'))
                ? 'images/gallery/the-kafe-floral-window-table.jpg'
                : 'images/cafe-333.jpeg'
        );

        $barCounterVisual = $imageService->resolvePictureData(
            is_file(public_path('images/gallery/the-kafe-bar-counter-seating.jpg'))
                ? 'images/gallery/the-kafe-bar-counter-seating.jpg'
                : 'images/cafe-22.jpeg'
        );

        $momoStoragePath = 'menu/the-kafe-steamed-momos.jpg';
        $momoVisual = $imageService->resolvePictureData(
            Storage::disk('public')->exists($momoStoragePath)
                ? $momoStoragePath
                : 'images/cafe-momo.jpeg'
        );

        return view('about', compact(
            'categoriesCount',
            'menuItemsCount',
            'combosCount',
            'storefrontVisual',
            'neonVisual',
            'seatingVisual',
            'decorVisual',
            'windowTableVisual',
            'barCounterVisual',
            'momoVisual',
        ));
    }
}
