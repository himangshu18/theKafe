@extends('layouts.admin')

@section('heading', $combo->exists ? 'Edit '.$combo->name : 'Create Combo')

@section('breadcrumb')
    <a href="{{ route('admin.combos.index') }}" class="hover:text-[#85134B]">Combos</a>
    <span>/</span>
    <span class="text-[#85134B]">{{ $combo->exists ? $combo->name : 'Create' }}</span>
@endsection

@section('content')
@php
    $currency = config('kafe.currency', '₹');
    $existingImage = $combo->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($combo->image_path) : null;
@endphp

<form method="POST" action="{{ $combo->exists ? route('admin.combos.update', $combo) : route('admin.combos.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($combo->exists) @method('PUT') @endif

    <x-admin.card title="Combo Details" icon="sparkles">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="admin-label">Combo Name</label>
                <input name="name" required maxlength="160" value="{{ old('name', $combo->name) }}" placeholder="e.g., Meal for Two" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Combo Type</label>
                <select name="kind" required class="admin-select">
                    <option value="meal" @selected(old('kind', $combo->kind ?: 'meal') === 'meal')>Meal Bundle (e.g. Meal for Two / Family)</option>
                    <option value="offer" @selected(old('kind', $combo->kind) === 'offer')>Combo Offer</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Base Combo Price ({{ $currency }})</label>
                <input name="price" type="number" min="0.01" step="0.01" required value="{{ old('price', $combo->price) }}" placeholder="499.00" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Display Sort Order</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $combo->sort_order ?? 0) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Starts At (optional)</label>
                <input name="starts_at" type="datetime-local" value="{{ old('starts_at', $combo->starts_at?->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Ends At (optional)</label>
                <input name="ends_at" type="datetime-local" value="{{ old('ends_at', $combo->ends_at?->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Description</label>
                <textarea name="description" rows="2" maxlength="1000" placeholder="Describe what makes this combo special..." class="admin-input">{{ old('description', $combo->description) }}</textarea>
            </div>
            <div x-data="{ preview: @js($existingImage) }">
                <label class="admin-label">Combo Image</label>
                <div class="flex items-center gap-3">
                    <input
                        name="image"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B]"
                        x-on:change="
                            if ($event.target.files[0]) {
                                const reader = new FileReader();
                                reader.onload = (e) => { preview = e.target.result; };
                                reader.readAsDataURL($event.target.files[0]);
                            }
                        "
                    >
                    <template x-if="preview">
                        <img :src="preview" class="h-12 w-12 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                    </template>
                </div>
            </div>
            <div class="flex items-center pt-5">
                <label class="flex items-center gap-2 text-sm font-semibold text-[#24212A]">
                    <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $combo->exists ? $combo->is_active : true)) class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                    <span>Active &amp; visible to customers</span>
                </label>
            </div>
        </div>
    </x-admin.card>

    {{-- Combo Builder Groups --}}
    @php
        $itemFoodTypeMap = $menuItems->mapWithKeys(fn ($mi) => [
            $mi->id => \App\Models\MenuItem::normalizeFoodType($mi->food_type),
        ]);
    @endphp
    <section
        x-data="{
            itemTypes: @js($itemFoodTypeMap),
            groups: @js($combo->exists
                ? $combo->groups->map(fn ($group) => [
                    'name' => $group->name,
                    'min_select' => $group->min_select,
                    'max_select' => $group->max_select,
                    'included_quantity' => $group->included_quantity,
                    'items' => $group->eligibleItems->map(fn ($item) => [
                        'menu_item_id' => $item->id,
                        'price_adjustment' => (string) $item->pivot->price_adjustment,
                    ])->values(),
                ])->values()
                : collect([['name' => '', 'min_select' => 1, 'max_select' => 1, 'included_quantity' => 1, 'items' => [['menu_item_id' => '', 'price_adjustment' => '0.00']]]])
            ),
            foodLabel(type) {
                if (type === 'non_veg') return 'NON-VEG';
                if (type === 'egg') return 'EGG';
                if (type === 'mixed') return 'MIXED';
                return 'VEG';
            },
            foodClasses(type) {
                if (type === 'non_veg') return 'bg-[#FEE2E2] text-[#B91C1C] border-[#B91C1C]/20';
                if (type === 'egg') return 'bg-[#FEF3C7] text-[#B45309] border-[#B45309]/20';
                if (type === 'mixed') return 'bg-slate-100 text-slate-700 border-slate-300/80';
                return 'bg-[#DCFCE7] text-[#15803D] border-[#15803D]/20';
            },
            comboClassification() {
                const types = new Set();
                this.groups.forEach(group => {
                    group.items.forEach(item => {
                        if (item.menu_item_id && this.itemTypes[item.menu_item_id]) {
                            types.add(this.itemTypes[item.menu_item_id]);
                        }
                    });
                });
                if (types.size === 0) return null;
                if (types.size === 1) return Array.from(types)[0];
                return 'mixed';
            }
        }"
        class="admin-card p-5 sm:p-6"
    >
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F1E3EA] pb-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold text-[#24212A]">Meal Builder Groups</h2>
                    <template x-if="comboClassification()">
                        <span
                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold"
                            :class="foodClasses(comboClassification())"
                            x-text="foodLabel(comboClassification())"
                        ></span>
                    </template>
                </div>
                <p class="text-xs text-[#77717A]">Define each course or choice slot (e.g., Main Pizza, Side Fries, Drinks) and eligible menu items. Combos with multiple food types automatically display as Mixed.</p>
            </div>
            <button
                type="button"
                @click="groups.push({name: '', min_select: 1, max_select: 1, included_quantity: 1, items: [{menu_item_id: '', price_adjustment: '0.00'}]})"
                class="admin-btn-secondary py-2 text-xs"
            >
                <x-admin.icon name="plus" class="h-3.5 w-3.5" />
                <span>Add Builder Group</span>
            </button>
        </div>

        <div class="mt-4 space-y-4">
            <template x-for="(group, groupIndex) in groups" :key="groupIndex">
                <fieldset class="rounded-2xl border border-[#F1E3EA] bg-[#FFF5F8]/40 p-4 sm:p-5">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label class="admin-label">Group Name</label>
                            <input :name="`groups[${groupIndex}][name]`" x-model="group.name" required maxlength="100" placeholder="e.g., Choose any Pizza" class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label">Min Selections</label>
                            <input :name="`groups[${groupIndex}][min_select]`" x-model.number="group.min_select" type="number" min="0" max="20" required class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label">Max Selections</label>
                            <input :name="`groups[${groupIndex}][max_select]`" x-model.number="group.max_select" type="number" min="1" max="20" required class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label">Quantity per Selection</label>
                            <input :name="`groups[${groupIndex}][included_quantity]`" x-model.number="group.included_quantity" type="number" min="1" max="20" required class="admin-input">
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-[#F1E3EA] pt-4">
                        <p class="text-xs font-bold text-[#77717A]">Eligible Menu Items</p>
                        <template x-for="(item, itemIndex) in group.items" :key="itemIndex">
                            <div class="grid items-center gap-2.5 sm:grid-cols-[1fr_auto_180px_auto]">
                                <select :name="`groups[${groupIndex}][items][${itemIndex}][menu_item_id]`" x-model.number="item.menu_item_id" required class="admin-select">
                                    <option value="">Select eligible menu item</option>
                                    @foreach($menuItems as $menuItem)
                                        @php
                                            $normType = \App\Models\MenuItem::normalizeFoodType($menuItem->food_type);
                                            $shortLabel = \App\Models\MenuItem::FOOD_TYPES[$normType]['short'] ?? 'VEG';
                                        @endphp
                                        <option value="{{ $menuItem->id }}">[{{ $shortLabel }}] {{ $menuItem->name }} · {{ $currency }}{{ number_format((float) $menuItem->price, 2) }}</option>
                                    @endforeach
                                </select>
                                <div class="flex items-center">
                                    <template x-if="item.menu_item_id && itemTypes[item.menu_item_id]">
                                        <span
                                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[10px] font-bold"
                                            :class="foodClasses(itemTypes[item.menu_item_id])"
                                            x-text="foodLabel(itemTypes[item.menu_item_id])"
                                        ></span>
                                    </template>
                                </div>
                                <input :name="`groups[${groupIndex}][items][${itemIndex}][price_adjustment]`" x-model="item.price_adjustment" type="number" step="0.01" required placeholder="Price adj. (0.00)" class="admin-input">
                                <button type="button" @click="group.items.splice(itemIndex, 1)" class="rounded-lg p-2 text-[#DC3545] hover:bg-rose-50">
                                    <x-admin.icon name="trash-2" class="h-4 w-4" />
                                </button>
                            </div>
                        </template>
                        <div class="flex items-center justify-between pt-1">
                            <button
                                type="button"
                                @click="group.items.push({menu_item_id: '', price_adjustment: '0.00'})"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#85134B] hover:text-[#E83287]"
                            >
                                <x-admin.icon name="plus" class="h-3.5 w-3.5" />
                                <span>Add Eligible Item</span>
                            </button>
                            <button type="button" x-show="groups.length > 1" @click="groups.splice(groupIndex, 1)" class="text-xs font-semibold text-[#DC3545] hover:underline">
                                Remove Group
                            </button>
                        </div>
                    </div>
                </fieldset>
            </template>
        </div>
    </section>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('admin.combos.index') }}" class="admin-btn-secondary">Back to Combos</a>
        <button type="submit" class="admin-btn-accent px-6">Save Combo</button>
    </div>
</form>
@endsection
