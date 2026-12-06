<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use App\Services\GalleryImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryPhotoController extends Controller
{
    public function index(): View
    {
        $photos = GalleryPhoto::query()->ordered()->get();

        return view('admin.gallery.index', [
            'photos' => $photos,
            'categories' => GalleryPhoto::CATEGORIES,
            'totalCount' => $photos->count(),
            'activeCount' => $photos->where('is_active', true)->count(),
            'hiddenCount' => $photos->where('is_active', false)->count(),
        ]);
    }

    public function store(Request $request, GalleryImageService $imageService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::in(GalleryPhoto::CATEGORIES)],
            'caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);

        $stored = $imageService->storeUploaded($request->file('image'), $validated['title']);

        $nextOrder = $validated['sort_order']
            ?? ((int) GalleryPhoto::query()->max('sort_order') + 1);

        GalleryPhoto::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'alt_text' => $validated['alt_text'],
            'image_path' => $stored['image_path'],
            'width' => $stored['width'],
            'height' => $stored['height'],
            'sort_order' => $nextOrder,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Gallery photograph added.');
    }

    public function update(Request $request, GalleryPhoto $galleryPhoto, GalleryImageService $imageService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::in(GalleryPhoto::CATEGORIES)],
            'caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);

        $imageData = [];
        if ($request->hasFile('image')) {
            $imageService->deleteManagedAsset($galleryPhoto->image_path);
            $stored = $imageService->storeUploaded($request->file('image'), $validated['title']);
            $imageData = [
                'image_path' => $stored['image_path'],
                'width' => $stored['width'],
                'height' => $stored['height'],
            ];
        }

        $galleryPhoto->update([
            ...$imageData,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'alt_text' => $validated['alt_text'],
            'sort_order' => $validated['sort_order'] ?? $galleryPhoto->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Gallery photograph updated.');
    }

    public function toggle(GalleryPhoto $galleryPhoto): RedirectResponse
    {
        $galleryPhoto->update([
            'is_active' => ! $galleryPhoto->is_active,
        ]);

        return back()->with('success', $galleryPhoto->is_active ? 'Gallery photograph published.' : 'Gallery photograph hidden from website.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'gallery_photo_id' => ['required', 'integer', 'exists:gallery_photos,id'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $ordered = GalleryPhoto::query()->ordered()->get()->values();
        $index = $ordered->search(fn (GalleryPhoto $photo): bool => $photo->id === (int) $validated['gallery_photo_id']);

        if ($index !== false) {
            $targetIndex = $validated['direction'] === 'up' ? $index - 1 : $index + 1;
            if ($targetIndex >= 0 && $targetIndex < $ordered->count()) {
                $moved = $ordered->pull($index);
                $rebuilt = $ordered->values();
                $rebuilt->splice($targetIndex, 0, [$moved]);

                foreach ($rebuilt->values() as $position => $photo) {
                    $photo->update(['sort_order' => $position + 1]);
                }
            }
        }

        return back()->with('success', 'Gallery order updated.');
    }

    public function destroy(GalleryPhoto $galleryPhoto, GalleryImageService $imageService): RedirectResponse
    {
        $imageService->deleteManagedAsset($galleryPhoto->image_path);
        $galleryPhoto->delete();

        return back()->with('success', 'Gallery photograph removed.');
    }
}
