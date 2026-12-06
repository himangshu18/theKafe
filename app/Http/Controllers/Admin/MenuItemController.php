<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuItemRequest;
use App\Http\Requests\Admin\UpdateMenuItemRequest;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'food_type' => ['nullable', 'in:veg,non_veg,egg'],
            'category' => ['nullable', 'integer', 'exists:menu_categories,id'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $foodType = $validated['food_type'] ?? null;
        $categoryId = $validated['category'] ?? null;
        $search = trim((string) ($validated['q'] ?? ''));

        $items = MenuItem::with(['category', 'images', 'variations', 'addonGroups'])
            ->withCount(['variations', 'addonGroups', 'availabilitySchedules'])
            ->when($foodType, fn ($query, $type) => $query->where('food_type', $type))
            ->when($categoryId, fn ($query, $id) => $query->where('menu_category_id', $id))
            ->when($search !== '', function ($query) use ($search): void {
                $normalized = strtolower($search);
                $matchedTypes = [];
                if (str_contains('vegetarian', $normalized) || $normalized === 'veg') {
                    $matchedTypes[] = 'veg';
                }
                if (str_contains('non-vegetarian', $normalized) || str_contains('non vegetarian', $normalized) || str_contains('non_veg', $normalized) || str_contains($normalized, 'chicken')) {
                    $matchedTypes[] = 'non_veg';
                }
                if (str_contains('egg', $normalized)) {
                    $matchedTypes[] = 'egg';
                }

                $query->where(function ($subQuery) use ($search, $matchedTypes): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                    if ($matchedTypes !== []) {
                        $subQuery->orWhereIn('food_type', $matchedTypes);
                    }
                });
            })
            ->orderBy('sort_order')
            ->get();
        $categories = MenuCategory::orderBy('sort_order')->get();

        return view('admin.menu.index', [
            'items' => $items,
            'categories' => $categories,
            'activeFoodType' => $foodType,
            'activeCategoryId' => $categoryId,
            'search' => $search,
        ]);
    }

    public function store(StoreMenuItemRequest $request)
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('menu', 'public');
        }

        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['preparation_minutes'] = $data['preparation_minutes'] ?? 0;

        MenuItem::create($data);

        return back()->with('success', 'Menu item added.');
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem)
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            $data['image_path'] = $request->file('image')->store('menu', 'public');
        }

        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? $menuItem->sort_order;
        $data['preparation_minutes'] = $data['preparation_minutes'] ?? $menuItem->preparation_minutes ?? 0;

        $menuItem->update($data);

        return back()->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image_path) {
            Storage::disk('public')->delete($menuItem->image_path);
        }
        $menuItem->delete();

        return back()->with('success', 'Menu item removed.');
    }
}
