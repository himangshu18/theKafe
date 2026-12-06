@extends('layouts.admin')

@section('heading', 'Customize '.$item->name)

@section('breadcrumb')
    <a href="{{ route('admin.menu.index') }}" class="hover:text-[#85134B]">Menu Items</a>
    <span>/</span>
    <span class="text-[#85134B]">{{ $item->name }}</span>
@endsection

@section('content')
@php
    $currency = config('kafe.currency', '₹');
@endphp

<form method="POST" action="{{ route('admin.menu.customize.update', $item) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Top Item Summary --}}
    <div class="admin-card flex flex-wrap items-center justify-between gap-4 p-5">
        <div class="flex items-center gap-3.5">
            <a href="{{ route('admin.menu.index') }}" class="admin-btn-secondary py-2 text-xs">
                <x-admin.icon name="arrow-left" class="h-4 w-4" />
                <span>Back to Menu</span>
            </a>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold text-[#24212A]">{{ $item->name }}</h2>
                    <x-food-type-badge :type="$item->food_type" size="xs" />
                </div>
                <p class="text-xs text-[#77717A]">
                    {{ $item->category?->name }} · Base Price: {{ $currency }}{{ number_format((float) $item->price, 2) }}
                </p>
            </div>
        </div>
        <button type="submit" class="admin-btn-accent">
            <x-admin.icon name="check" class="h-4 w-4" />
            <span>Save Customizations</span>
        </button>
    </div>

    {{-- Variations --}}
    <section
        x-data="{
            variations: @js($item->variations->map(fn ($variation) => [
                'id' => $variation->id,
                'name' => $variation->name,
                'price' => (string) $variation->price,
                'is_available' => $variation->is_available,
                'sort_order' => $variation->sort_order,
            ])->values())
        }"
        class="admin-card p-5 sm:p-6"
    >
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F1E3EA] pb-4">
            <div>
                <h3 class="text-base font-bold text-[#24212A]">Sizes &amp; Price Variations</h3>
                <p class="text-xs text-[#77717A]">Examples: Regular, Medium, Large, Half Plate, Full Plate.</p>
            </div>
            <button
                type="button"
                @click="variations.push({id: null, name: '', price: '', is_available: true, sort_order: variations.length})"
                class="admin-btn-secondary py-2 text-xs"
            >
                <x-admin.icon name="plus" class="h-3.5 w-3.5" />
                <span>Add Variation</span>
            </button>
        </div>

        <div class="mt-4 space-y-3">
            <template x-for="(variation, index) in variations" :key="variation.id || `new-${index}`">
                <div class="grid items-center gap-3 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/40 p-3.5 sm:grid-cols-[1fr_1fr_auto_auto]">
                    <input type="hidden" :name="`variations[${index}][id]`" :value="variation.id">
                    <input type="hidden" :name="`variations[${index}][sort_order]`" :value="variation.sort_order">
                    <div>
                        <label class="admin-label">Variation Name</label>
                        <input :name="`variations[${index}][name]`" x-model="variation.name" required maxlength="100" placeholder="e.g., Large" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Price ({{ $currency }})</label>
                        <input :name="`variations[${index}][price]`" x-model="variation.price" type="number" min="0" step="0.01" required placeholder="0.00" class="admin-input">
                    </div>
                    <label class="flex items-center gap-2 pt-5 text-xs font-semibold text-[#24212A]">
                        <input :name="`variations[${index}][is_available]`" x-model="variation.is_available" type="checkbox" value="1" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Available</span>
                    </label>
                    <button type="button" @click="variations.splice(index, 1)" class="admin-btn-danger mt-5">
                        <x-admin.icon name="trash-2" class="h-3.5 w-3.5" />
                    </button>
                </div>
            </template>
            <p x-show="variations.length === 0" class="rounded-xl border border-dashed border-[#F1E3EA] py-6 text-center text-xs text-[#77717A]">
                No variations added — the base item price ({{ $currency }}{{ number_format((float) $item->price, 2) }}) will be used.
            </p>
        </div>
    </section>

    {{-- Add-on Groups --}}
    <section
        x-data="{
            groups: @js($item->addonGroups->map(fn ($group) => [
                'id' => $group->id,
                'name' => $group->name,
                'min_select' => $group->min_select,
                'max_select' => $group->max_select,
                'is_required' => $group->is_required,
                'options' => $group->options->map(fn ($option) => [
                    'id' => $option->id,
                    'name' => $option->name,
                    'price_delta' => (string) $option->price_delta,
                    'is_available' => $option->is_available,
                ])->values(),
            ])->values())
        }"
        class="admin-card p-5 sm:p-6"
    >
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F1E3EA] pb-4">
            <div>
                <h3 class="text-base font-bold text-[#24212A]">Add-ons &amp; Customization Groups</h3>
                <p class="text-xs text-[#77717A]">Configure optional or required choices, min/max limits, and extra charges.</p>
            </div>
            <button
                type="button"
                @click="groups.push({id: null, name: '', min_select: 0, max_select: 1, is_required: false, options: [{id: null, name: '', price_delta: '0.00', is_available: true}]})"
                class="admin-btn-secondary py-2 text-xs"
            >
                <x-admin.icon name="plus" class="h-3.5 w-3.5" />
                <span>Add Customization Group</span>
            </button>
        </div>

        <div class="mt-4 space-y-4">
            <template x-for="(group, groupIndex) in groups" :key="group.id || `new-${groupIndex}`">
                <fieldset class="rounded-2xl border border-[#F1E3EA] bg-[#FFF5F8]/35 p-4 sm:p-5">
                    <input type="hidden" :name="`addon_groups[${groupIndex}][id]`" :value="group.id">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label class="admin-label">Group Name</label>
                            <input :name="`addon_groups[${groupIndex}][name]`" x-model="group.name" required maxlength="100" placeholder="e.g., Extra Toppings" class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label">Min Selection</label>
                            <select :name="`addon_groups[${groupIndex}][min_select]`" x-model.number="group.min_select" class="admin-select">
                                <template x-for="n in 20"><option :value="n - 1" x-text="n - 1"></option></template>
                            </select>
                        </div>
                        <div>
                            <label class="admin-label">Max Selection</label>
                            <select :name="`addon_groups[${groupIndex}][max_select]`" x-model.number="group.max_select" class="admin-select">
                                <template x-for="n in 20"><option :value="n" x-text="n"></option></template>
                            </select>
                        </div>
                        <div class="flex items-center justify-between gap-2 pt-5">
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#24212A]">
                                <input :name="`addon_groups[${groupIndex}][is_required]`" x-model="group.is_required" type="checkbox" value="1" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                                <span>Required</span>
                            </label>
                            <button type="button" @click="groups.splice(groupIndex, 1)" class="text-xs font-semibold text-[#DC3545] hover:underline">Remove Group</button>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-[#F1E3EA] pt-4">
                        <p class="text-xs font-bold text-[#77717A]">Options</p>
                        <template x-for="(option, optionIndex) in group.options" :key="option.id || `new-${optionIndex}`">
                            <div class="grid items-center gap-2.5 sm:grid-cols-[1fr_1fr_auto_auto]">
                                <input type="hidden" :name="`addon_groups[${groupIndex}][options][${optionIndex}][id]`" :value="option.id">
                                <input :name="`addon_groups[${groupIndex}][options][${optionIndex}][name]`" x-model="option.name" required maxlength="100" placeholder="Option name (e.g., Extra Cheese)" class="admin-input">
                                <input :name="`addon_groups[${groupIndex}][options][${optionIndex}][price_delta]`" x-model="option.price_delta" type="number" step="0.01" required placeholder="Extra charge (0.00)" class="admin-input">
                                <label class="flex items-center gap-2 text-xs font-semibold text-[#24212A]">
                                    <input :name="`addon_groups[${groupIndex}][options][${optionIndex}][is_available]`" x-model="option.is_available" type="checkbox" value="1" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                                    <span>Available</span>
                                </label>
                                <button type="button" @click="group.options.splice(optionIndex, 1)" class="rounded-lg p-2 text-[#DC3545] hover:bg-rose-50">
                                    <x-admin.icon name="trash-2" class="h-4 w-4" />
                                </button>
                            </div>
                        </template>
                        <button
                            type="button"
                            @click="group.options.push({id: null, name: '', price_delta: '0.00', is_available: true})"
                            class="inline-flex items-center gap-1 pt-1 text-xs font-semibold text-[#85134B] hover:text-[#E83287]"
                        >
                            <x-admin.icon name="plus" class="h-3.5 w-3.5" />
                            <span>Add Option</span>
                        </button>
                    </div>
                </fieldset>
            </template>
            <p x-show="groups.length === 0" class="rounded-xl border border-dashed border-[#F1E3EA] py-6 text-center text-xs text-[#77717A]">
                No add-on groups configured for this item.
            </p>
        </div>
    </section>

    {{-- Availability Schedule --}}
    <section
        x-data="{
            schedules: @js($item->availabilitySchedules->map(fn ($schedule) => [
                'day_of_week' => $schedule->day_of_week,
                'starts_at' => substr($schedule->starts_at, 0, 5),
                'ends_at' => substr($schedule->ends_at, 0, 5),
                'is_available' => $schedule->is_available,
            ])->values())
        }"
        class="admin-card p-5 sm:p-6"
    >
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F1E3EA] pb-4">
            <div>
                <h3 class="text-base font-bold text-[#24212A]">Availability Time Windows</h3>
                <p class="text-xs text-[#77717A]">Leave empty if this item is available at all operating hours.</p>
            </div>
            <button
                type="button"
                @click="schedules.push({day_of_week: 0, starts_at: '09:00', ends_at: '17:00', is_available: true})"
                class="admin-btn-secondary py-2 text-xs"
            >
                <x-admin.icon name="plus" class="h-3.5 w-3.5" />
                <span>Add Time Window</span>
            </button>
        </div>

        <div class="mt-4 space-y-3">
            <template x-for="(schedule, index) in schedules" :key="index">
                <div class="grid items-center gap-3 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/40 p-3.5 sm:grid-cols-[1fr_1fr_1fr_auto_auto]">
                    <select :name="`schedules[${index}][day_of_week]`" x-model.number="schedule.day_of_week" class="admin-select">
                        <template x-for="(day, dayIndex) in ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']" :key="dayIndex">
                            <option :value="dayIndex" x-text="day"></option>
                        </template>
                    </select>
                    <input :name="`schedules[${index}][starts_at]`" x-model="schedule.starts_at" type="time" required class="admin-input">
                    <input :name="`schedules[${index}][ends_at]`" x-model="schedule.ends_at" type="time" required class="admin-input">
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#24212A]">
                        <input :name="`schedules[${index}][is_available]`" x-model="schedule.is_available" type="checkbox" value="1" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Active</span>
                    </label>
                    <button type="button" @click="schedules.splice(index, 1)" class="admin-btn-danger">
                        <x-admin.icon name="trash-2" class="h-3.5 w-3.5" />
                    </button>
                </div>
            </template>
        </div>
    </section>

    {{-- Gallery Images --}}
    <x-admin.card title="Item Gallery Photos" icon="image">
        <div class="grid gap-5 sm:grid-cols-[1fr_2fr]">
            <div>
                <label class="admin-label">Upload Additional Images</label>
                <input
                    type="file"
                    name="images[]"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp"
                    class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-[#85134B] hover:file:bg-[#FFE0EE]"
                >
                <p class="mt-1.5 text-[11px] text-[#77717A]">JPG, PNG, or WebP up to 4MB each.</p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @forelse($item->images as $image)
                    <label class="group relative overflow-hidden rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 p-2 text-xs">
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text ?? $item->name }}" class="h-24 w-full rounded-lg object-cover">
                        <span class="mt-2 flex items-center gap-1.5 font-medium text-[#DC3545]">
                            <input type="checkbox" name="remove_image_ids[]" value="{{ $image->id }}" class="rounded border-[#F1E3EA] text-[#DC3545] focus:ring-[#DC3545]">
                            <span>Remove</span>
                        </span>
                    </label>
                @empty
                    <div class="col-span-full flex items-center justify-center rounded-xl border border-dashed border-[#F1E3EA] py-6 text-xs text-[#77717A]">
                        No gallery images uploaded yet.
                    </div>
                @endforelse
            </div>
        </div>
    </x-admin.card>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('admin.menu.index') }}" class="admin-btn-secondary">Back to Menu Items</a>
        <button type="submit" class="admin-btn-accent px-6">Save All Customizations</button>
    </div>
</form>
@endsection
