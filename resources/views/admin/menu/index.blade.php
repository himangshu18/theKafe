@extends('layouts.admin')

@php
    $activeTab = request()->query('tab', 'items');
    $headingText = match ($activeTab) {
        'variations' => 'Menu Variations',
        'addons' => 'Add-ons & Customization Groups',
        default => 'Menu Items',
    };
@endphp

@section('heading', $headingText)

@section('content')
@php
    $currency = config('kafe.currency', '₹');
    $openAddOnLoad = request()->query('action') === 'add' || $errors->any();
@endphp

<div
    x-data="{
        viewMode: (window.localStorage.getItem('kafe_menu_view') || 'table'),
        search: @js($search ?? ''),
        categoryFilter: @js($activeCategoryId ? (string) $activeCategoryId : ''),
        foodFilter: @js($activeFoodType ?? ''),
        statusFilter: '',
        addFoodType: @js(old('food_type', 'veg')),
        addModalOpen: {{ $openAddOnLoad ? 'true' : 'false' }},
        editModalOpen: false,
        deleteModalOpen: false,
        addPreview: null,
        editForm: {
            action: '',
            customizeUrl: '',
            menu_category_id: '',
            name: '',
            price: '',
            food_type: 'veg',
            preparation_minutes: 0,
            sort_order: 0,
            description: '',
            is_available: true,
            is_featured: false,
            imagePreview: null,
        },
        deleteForm: {
            action: '',
            name: '',
        },
        setViewMode(mode) {
            this.viewMode = mode;
            try { window.localStorage.setItem('kafe_menu_view', mode); } catch (_) {}
        },
        matches(name, categoryId, foodType, isAvailable) {
            const q = this.search.trim().toLowerCase();
            if (q) {
                const foodLabels = {
                    veg: 'veg vegetarian',
                    non_veg: 'non-veg non veg non-vegetarian chicken',
                    egg: 'egg contains egg',
                };
                const haystack = `${name} ${foodLabels[foodType] || foodType}`.toLowerCase();
                if (!haystack.includes(q)) return false;
            }
            if (this.categoryFilter && String(categoryId) !== String(this.categoryFilter)) return false;
            if (this.foodFilter && foodType !== this.foodFilter) return false;
            if (this.statusFilter === 'available' && !isAvailable) return false;
            if (this.statusFilter === 'hidden' && isAvailable) return false;
            return true;
        },
        openEdit(item) {
            this.editForm = { ...item };
            this.editModalOpen = true;
        },
        openDelete(action, name) {
            this.deleteForm = { action, name };
            this.deleteModalOpen = true;
        }
    }"
    class="space-y-6"
>
    {{-- Top Tabs & Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.menu.index') }}" class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ !in_array($activeTab, ['variations', 'addons'], true) ? 'border-[#E83287] bg-[#85134B] text-white' : 'border-[#F1E3EA] bg-white text-[#77717A] hover:border-[#F6A9CA]' }}">
                All Menu Items ({{ $items->count() }})
            </a>
            <a href="{{ route('admin.menu.index', ['tab' => 'variations']) }}" class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeTab === 'variations' ? 'border-[#E83287] bg-[#85134B] text-white' : 'border-[#F1E3EA] bg-white text-[#77717A] hover:border-[#F6A9CA]' }}">
                Variations Overview
            </a>
            <a href="{{ route('admin.menu.index', ['tab' => 'addons']) }}" class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeTab === 'addons' ? 'border-[#E83287] bg-[#85134B] text-white' : 'border-[#F1E3EA] bg-white text-[#77717A] hover:border-[#F6A9CA]' }}">
                Add-ons Overview
            </a>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-[#F1E3EA] bg-white px-4 py-1.5 text-xs font-semibold text-[#77717A] transition hover:border-[#F6A9CA] hover:text-[#24212A]">
                Categories ({{ $categories->count() }})
            </a>
        </div>

        <div class="flex items-center gap-2.5">
            <div class="inline-flex rounded-xl border border-[#F1E3EA] bg-white p-1">
                <button type="button" @click="setViewMode('table')" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition" :class="viewMode === 'table' ? 'bg-[#85134B] text-white' : 'text-[#77717A] hover:text-[#24212A]'">
                    <x-admin.icon name="list" class="h-3.5 w-3.5" />
                    <span class="hidden sm:inline">Table</span>
                </button>
                <button type="button" @click="setViewMode('grid')" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition" :class="viewMode === 'grid' ? 'bg-[#85134B] text-white' : 'text-[#77717A] hover:text-[#24212A]'">
                    <x-admin.icon name="grid" class="h-3.5 w-3.5" />
                    <span class="hidden sm:inline">Grid</span>
                </button>
            </div>

            <button type="button" @click="addModalOpen = true" class="admin-btn-accent">
                <x-admin.icon name="plus" class="h-4 w-4" />
                <span>Add Menu Item</span>
            </button>
        </div>
    </div>

    @if(in_array($activeTab, ['variations', 'addons'], true))
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#F6A9CA] bg-gradient-to-r from-[#FFF0F6] to-white px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E83287] text-white">
                    <x-admin.icon name="sliders" class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-sm font-bold text-[#24212A]">
                        {{ $activeTab === 'variations' ? 'Manage Item Sizes & Price Variations' : 'Manage Customization Groups & Add-ons' }}
                    </p>
                    <p class="text-xs text-[#77717A]">
                        Select any menu item below to configure its {{ $activeTab === 'variations' ? 'sizes and variation pricing' : 'required/optional add-on groups, limits, and extra charges' }}.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Search & Filter Controls --}}
    <x-admin.card padding="p-4">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="relative">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#77717A]" />
                <input x-model="search" type="search" placeholder="Search item name or food type (veg, non-veg, egg)..." class="admin-input pl-10">
            </div>
            <select x-model="categoryFilter" class="admin-select">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select x-model="foodFilter" class="admin-select">
                <option value="">All Food Types</option>
                <option value="veg">Vegetarian (VEG)</option>
                <option value="non_veg">Non-Vegetarian (NON-VEG)</option>
                <option value="egg">Egg (EGG)</option>
            </select>
            <select x-model="statusFilter" class="admin-select">
                <option value="">All Availability</option>
                <option value="available">Available Only</option>
                <option value="hidden">Hidden Only</option>
            </select>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-2">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#77717A]">Quick Food Filter:</span>
            <button type="button" @click="foodFilter = ''" class="rounded-full border px-3 py-1 text-xs font-semibold transition" :class="foodFilter === '' ? 'border-[#85134B] bg-[#85134B] text-white' : 'border-[#F1E3EA] bg-white text-[#77717A] hover:border-[#F6A9CA]'">All</button>
            <button type="button" @click="foodFilter = 'veg'" class="rounded-full border px-3 py-1 text-xs font-bold transition" :class="foodFilter === 'veg' ? 'border-[#15803D] bg-[#DCFCE7] text-[#15803D] ring-2 ring-[#15803D]/20' : 'border-[#15803D]/20 bg-[#DCFCE7]/60 text-[#15803D] hover:bg-[#DCFCE7]'">VEG</button>
            <button type="button" @click="foodFilter = 'non_veg'" class="rounded-full border px-3 py-1 text-xs font-bold transition" :class="foodFilter === 'non_veg' ? 'border-[#B91C1C] bg-[#FEE2E2] text-[#B91C1C] ring-2 ring-[#B91C1C]/20' : 'border-[#B91C1C]/20 bg-[#FEE2E2]/60 text-[#B91C1C] hover:bg-[#FEE2E2]'">NON-VEG</button>
            <button type="button" @click="foodFilter = 'egg'" class="rounded-full border px-3 py-1 text-xs font-bold transition" :class="foodFilter === 'egg' ? 'border-[#B45309] bg-[#FEF3C7] text-[#B45309] ring-2 ring-[#B45309]/20' : 'border-[#B45309]/20 bg-[#FEF3C7]/60 text-[#B45309] hover:bg-[#FEF3C7]'">EGG</button>
        </div>
    </x-admin.card>

    @if($items->isEmpty())
        <x-admin.empty-state
            icon="utensils"
            title="No menu items yet"
            description="Create your first dish or beverage to start building The Kafé menu."
        >
            <button type="button" @click="addModalOpen = true" class="admin-btn-accent">Add Menu Item</button>
        </x-admin.empty-state>
    @else
        {{-- Table View --}}
        <div x-show="viewMode === 'table'" class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="admin-table-head">
                        <tr>
                            <th class="px-5 py-3.5">Menu Item</th>
                            <th class="px-3 py-3.5">Category</th>
                            <th class="px-3 py-3.5">Price</th>
                            <th class="px-3 py-3.5">Status &amp; Type</th>
                            <th class="px-3 py-3.5">Customizations</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1E3EA]">
                        @foreach($items as $item)
                            @php
                                $normalizedFoodType = \App\Models\MenuItem::normalizeFoodType($item->food_type);
                                $itemPayload = [
                                    'action' => route('admin.menu.update', $item),
                                    'customizeUrl' => route('admin.menu.customize.edit', $item),
                                    'menu_category_id' => $item->menu_category_id,
                                    'name' => $item->name,
                                    'price' => (string) $item->price,
                                    'food_type' => $normalizedFoodType,
                                    'preparation_minutes' => (int) ($item->preparation_minutes ?? 0),
                                    'sort_order' => (int) $item->sort_order,
                                    'description' => (string) ($item->description ?? ''),
                                    'is_available' => (bool) $item->is_available,
                                    'is_featured' => (bool) $item->is_featured,
                                    'imagePreview' => $item->imageUrl(),
                                ];
                            @endphp
                            <tr
                                x-show="matches(@js($item->name), {{ $item->menu_category_id }}, @js($normalizedFoodType), {{ $item->is_available ? 'true' : 'false' }})"
                                class="transition hover:bg-[#FFF5F8]/50"
                            >
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if($item->imageUrl())
                                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" class="h-12 w-12 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                                        @else
                                            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl border border-[#F1E3EA] bg-[#FFF5F8] text-[#85134B]/40">
                                                <x-admin.icon name="image" class="h-5 w-5" />
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="truncate font-bold text-[#24212A]">{{ $item->name }}</p>
                                                <x-food-type-badge :type="$normalizedFoodType" size="xs" />
                                                @if($item->is_featured)
                                                    <x-admin.badge variant="featured">Featured</x-admin.badge>
                                                @endif
                                            </div>
                                            @if($item->description)
                                                <p class="mt-0.5 max-w-xs truncate text-xs text-[#77717A]">{{ $item->description }}</p>
                                            @endif
                                            @if(($item->preparation_minutes ?? 0) > 0)
                                                <p class="mt-0.5 text-[11px] text-[#77717A]">Prep: {{ $item->preparation_minutes }} mins</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 text-xs font-semibold text-[#77717A]">
                                    {{ $item->category?->name ?? 'Uncategorized' }}
                                </td>
                                <td class="px-3 py-3.5 font-bold text-[#24212A]">
                                    {{ $currency }}{{ number_format((float) $item->price, 2) }}
                                </td>
                                <td class="px-3 py-3.5">
                                    <x-admin.badge :variant="$item->is_available ? 'active' : 'inactive'" dot>
                                        {{ $item->is_available ? 'Available' : 'Hidden' }}
                                    </x-admin.badge>
                                </td>
                                <td class="px-3 py-3.5">
                                    <a href="{{ route('admin.menu.customize.edit', $item) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/70 px-3 py-1.5 text-xs font-semibold text-[#85134B] transition hover:border-[#E83287] hover:bg-[#FFF0F6]">
                                        <x-admin.icon name="sliders" class="h-3.5 w-3.5" />
                                        <span>{{ $item->variations_count }} var · {{ $item->addon_groups_count }} add-ons</span>
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openEdit(@js($itemPayload))" class="rounded-lg border border-[#F1E3EA] bg-white p-2 text-[#24212A] transition hover:border-[#E83287] hover:text-[#85134B]" title="Edit Item">
                                            <x-admin.icon name="edit" class="h-4 w-4" />
                                        </button>
                                        <button type="button" @click="openDelete(@js(route('admin.menu.destroy', $item)), @js($item->name))" class="rounded-lg border border-[#F1E3EA] bg-white p-2 text-[#DC3545] transition hover:border-rose-200 hover:bg-rose-50" title="Delete Item">
                                            <x-admin.icon name="trash-2" class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Card / Grid View --}}
        <div x-cloak x-show="viewMode === 'grid'" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($items as $item)
                @php
                    $normalizedFoodType = \App\Models\MenuItem::normalizeFoodType($item->food_type);
                    $itemPayload = [
                        'action' => route('admin.menu.update', $item),
                        'customizeUrl' => route('admin.menu.customize.edit', $item),
                        'menu_category_id' => $item->menu_category_id,
                        'name' => $item->name,
                        'price' => (string) $item->price,
                        'food_type' => $normalizedFoodType,
                        'preparation_minutes' => (int) ($item->preparation_minutes ?? 0),
                        'sort_order' => (int) $item->sort_order,
                        'description' => (string) ($item->description ?? ''),
                        'is_available' => (bool) $item->is_available,
                        'is_featured' => (bool) $item->is_featured,
                        'imagePreview' => $item->imageUrl(),
                    ];
                @endphp
                <article
                    x-show="matches(@js($item->name), {{ $item->menu_category_id }}, @js($normalizedFoodType), {{ $item->is_available ? 'true' : 'false' }})"
                    class="admin-card flex flex-col overflow-hidden transition hover:border-[#F6A9CA]"
                >
                    <div class="relative h-40 bg-[#FFF5F8]">
                        @if($item->imageUrl())
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-[#85134B]/25">
                                <x-admin.icon name="coffee" class="h-12 w-12" />
                            </div>
                        @endif
                        <div class="absolute left-3 top-3 flex gap-1.5">
                            <x-admin.badge :variant="$item->is_available ? 'active' : 'inactive'" dot>
                                {{ $item->is_available ? 'Available' : 'Hidden' }}
                            </x-admin.badge>
                            @if($item->is_featured)
                                <x-admin.badge variant="featured">Featured</x-admin.badge>
                            @endif
                        </div>
                        <div class="absolute right-3 top-3">
                            <x-food-type-badge :type="$normalizedFoodType" size="xs" />
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#85134B]">{{ $item->category?->name }}</p>
                                <h3 class="mt-0.5 truncate text-sm font-bold text-[#24212A]">{{ $item->name }}</h3>
                            </div>
                            <span class="whitespace-nowrap text-base font-extrabold text-[#24212A]">{{ $currency }}{{ number_format((float) $item->price, 2) }}</span>
                        </div>

                        @if($item->description)
                            <p class="mt-1.5 line-clamp-2 text-xs text-[#77717A]">{{ $item->description }}</p>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-1.5">
                            <x-food-type-badge :type="$normalizedFoodType" size="xs" />
                            @if(($item->preparation_minutes ?? 0) > 0)
                                <span class="text-[11px] text-[#77717A]">{{ $item->preparation_minutes }} min</span>
                            @endif
                        </div>

                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-[#F1E3EA] pt-3 text-xs">
                            <a href="{{ route('admin.menu.customize.edit', $item) }}" class="font-semibold text-[#85134B] hover:text-[#E83287]">
                                Variations ({{ $item->variations_count }}) &amp; Add-ons ({{ $item->addon_groups_count }})
                            </a>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="openEdit(@js($itemPayload))" class="rounded-lg p-1.5 text-[#77717A] hover:bg-[#FFF5F8] hover:text-[#85134B]">
                                    <x-admin.icon name="edit" class="h-4 w-4" />
                                </button>
                                <button type="button" @click="openDelete(@js(route('admin.menu.destroy', $item)), @js($item->name))" class="rounded-lg p-1.5 text-[#DC3545] hover:bg-rose-50">
                                    <x-admin.icon name="trash-2" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Add Menu Item Modal --}}
    <x-admin.modal name="addModalOpen" title="Add New Menu Item" maxWidth="max-w-2xl">
        <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="admin-label">Category</label>
                <select name="menu_category_id" required class="admin-select">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('menu_category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Item Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="160" placeholder="e.g., Rose Delight Shake" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Price ({{ $currency }})</label>
                <input type="number" min="0" max="99999999.99" step="0.01" name="price" value="{{ old('price') }}" required placeholder="0.00" class="admin-input">
            </div>
            <div>
                <label class="admin-label flex items-center justify-between">
                    <span>Food Type</span>
                    <span
                        class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                        :class="addFoodType === 'non_veg' ? 'bg-[#FEE2E2] text-[#B91C1C]' : (addFoodType === 'egg' ? 'bg-[#FEF3C7] text-[#B45309]' : 'bg-[#DCFCE7] text-[#15803D]')"
                        x-text="addFoodType === 'non_veg' ? 'NON-VEG' : (addFoodType === 'egg' ? 'EGG' : 'VEG')"
                    ></span>
                </label>
                <select name="food_type" x-model="addFoodType" required class="admin-select">
                    <option value="veg">Vegetarian (VEG)</option>
                    <option value="non_veg">Non-Vegetarian (NON-VEG)</option>
                    <option value="egg">Egg (EGG)</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Preparation Time (minutes)</label>
                <input type="number" name="preparation_minutes" min="0" max="1440" value="{{ old('preparation_minutes', 0) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Display Sort Order</label>
                <input type="number" name="sort_order" min="0" max="65535" value="{{ old('sort_order', 0) }}" class="admin-input">
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Description</label>
                <textarea name="description" rows="2" maxlength="1000" placeholder="Short appetizing description for customers..." class="admin-input">{{ old('description') }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Item Photo</label>
                <div class="flex items-center gap-4">
                    <input
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B] hover:file:bg-[#FFE0EE]"
                        x-on:change="
                            if ($event.target.files[0]) {
                                const reader = new FileReader();
                                reader.onload = (e) => { addPreview = e.target.result; };
                                reader.readAsDataURL($event.target.files[0]);
                            }
                        "
                    >
                    <template x-if="addPreview">
                        <img :src="addPreview" class="h-14 w-14 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                    </template>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-6 pt-1 sm:col-span-2">
                <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                    <input type="checkbox" name="is_available" value="1" checked class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                    <span>Available for ordering</span>
                </label>
                <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                    <span>Featured on home page</span>
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4 sm:col-span-2">
                <button type="button" @click="addModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-accent">Save Menu Item</button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Edit Menu Item Modal --}}
    <x-admin.modal name="editModalOpen" title="Edit Menu Item" maxWidth="max-w-2xl">
        <form method="POST" :action="editForm.action" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2">
            @csrf
            @method('PUT')
            <div>
                <label class="admin-label">Category</label>
                <select name="menu_category_id" x-model="editForm.menu_category_id" required class="admin-select">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Item Name</label>
                <input type="text" name="name" x-model="editForm.name" required maxlength="160" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Price ({{ $currency }})</label>
                <input type="number" min="0" max="99999999.99" step="0.01" name="price" x-model="editForm.price" required class="admin-input">
            </div>
            <div>
                <label class="admin-label flex items-center justify-between">
                    <span>Food Type</span>
                    <span
                        class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                        :class="editForm.food_type === 'non_veg' ? 'bg-[#FEE2E2] text-[#B91C1C]' : (editForm.food_type === 'egg' ? 'bg-[#FEF3C7] text-[#B45309]' : 'bg-[#DCFCE7] text-[#15803D]')"
                        x-text="editForm.food_type === 'non_veg' ? 'NON-VEG' : (editForm.food_type === 'egg' ? 'EGG' : 'VEG')"
                    ></span>
                </label>
                <select name="food_type" x-model="editForm.food_type" required class="admin-select">
                    <option value="veg">Vegetarian (VEG)</option>
                    <option value="non_veg">Non-Vegetarian (NON-VEG)</option>
                    <option value="egg">Egg (EGG)</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Preparation Time (minutes)</label>
                <input type="number" name="preparation_minutes" min="0" max="1440" x-model="editForm.preparation_minutes" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Display Sort Order</label>
                <input type="number" name="sort_order" min="0" max="65535" x-model="editForm.sort_order" class="admin-input">
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Description</label>
                <textarea name="description" rows="2" maxlength="1000" x-model="editForm.description" class="admin-input"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Update Photo</label>
                <div class="flex items-center gap-4">
                    <input
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B] hover:file:bg-[#FFE0EE]"
                        x-on:change="
                            if ($event.target.files[0]) {
                                const reader = new FileReader();
                                reader.onload = (e) => { editForm.imagePreview = e.target.result; };
                                reader.readAsDataURL($event.target.files[0]);
                            }
                        "
                    >
                    <template x-if="editForm.imagePreview">
                        <img :src="editForm.imagePreview" class="h-14 w-14 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                    </template>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4 pt-1 sm:col-span-2">
                <div class="flex flex-wrap items-center gap-5">
                    <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                        <input type="checkbox" name="is_available" value="1" x-model="editForm.is_available" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Available</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                        <input type="checkbox" name="is_featured" value="1" x-model="editForm.is_featured" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Featured</span>
                    </label>
                </div>
                <a :href="editForm.customizeUrl" class="text-xs font-semibold text-[#85134B] hover:text-[#E83287] hover:underline">
                    Manage Variations, Add-ons &amp; Schedule →
                </a>
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4 sm:col-span-2">
                <button type="button" @click="editModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-primary">Update Item</button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Delete Confirmation Modal --}}
    <x-admin.modal name="deleteModalOpen" title="Remove Menu Item" maxWidth="max-w-md">
        <form method="POST" :action="deleteForm.action" class="space-y-4">
            @csrf
            @method('DELETE')
            <p class="text-sm text-[#77717A]">
                Are you sure you want to remove <span class="font-bold text-[#24212A]" x-text="deleteForm.name"></span> from the menu?
            </p>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="deleteModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#DC3545] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700">
                    Delete Item
                </button>
            </div>
        </form>
    </x-admin.modal>
</div>
@endsection
