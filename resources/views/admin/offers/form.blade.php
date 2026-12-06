@extends('layouts.admin')

@section('heading', $offer->exists ? 'Edit '.$offer->name : 'Create Offer')

@section('breadcrumb')
    <a href="{{ route('admin.offers.index') }}" class="hover:text-[#85134B]">Discounts</a>
    <span>/</span>
    <span class="text-[#85134B]">{{ $offer->exists ? $offer->name : 'Create' }}</span>
@endsection

@section('content')
@php
    $currency = config('kafe.currency', '₹');
    $selectedIds = old('menu_item_ids', $offer->menuItems->pluck('id')->all());
@endphp

<form method="POST" action="{{ $offer->exists ? route('admin.offers.update', $offer) : route('admin.offers.store') }}" class="space-y-6">
    @csrf
    @if($offer->exists) @method('PUT') @endif

    <x-admin.card title="Discount Configuration" icon="percent">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="admin-label">Offer Name</label>
                <input name="name" required maxlength="160" value="{{ old('name', $offer->name) }}" placeholder="e.g., Afternoon Coffee Hour" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Discount Type</label>
                <select name="discount_type" class="admin-select">
                    <option value="percentage" @selected(old('discount_type', $offer->discount_type) === 'percentage')>Percentage (%)</option>
                    <option value="fixed" @selected(old('discount_type', $offer->discount_type) === 'fixed')>Fixed Amount ({{ $currency }})</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Discount Value</label>
                <input name="discount_value" type="number" min="0.01" step="0.01" required value="{{ old('discount_value', $offer->discount_value) }}" placeholder="15" class="admin-input">
            </div>
            <div class="flex items-center pt-5">
                <label class="flex items-center gap-2 text-sm font-semibold text-[#24212A]">
                    <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $offer->exists ? $offer->is_active : true)) class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                    <span>Active</span>
                </label>
            </div>
            <div>
                <label class="admin-label">Starts At (optional)</label>
                <input name="starts_at" type="datetime-local" value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Ends At (optional)</label>
                <input name="ends_at" type="datetime-local" value="{{ old('ends_at', $offer->ends_at?->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Description (optional)</label>
                <textarea name="description" rows="2" maxlength="1000" placeholder="Terms or customer-facing promo summary..." class="admin-input">{{ old('description', $offer->description) }}</textarea>
            </div>
        </div>
    </x-admin.card>

    <div x-data="{ itemQuery: '' }">
        <x-admin.card title="Eligible Menu Items" icon="utensils">
            <x-slot:headerActions>
                <div class="relative">
                    <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#77717A]" />
                    <input x-model="itemQuery" type="search" placeholder="Filter items..." class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/60 py-1.5 pl-8 pr-3 text-xs focus:border-[#E83287] focus:bg-white focus:outline-none">
                </div>
            </x-slot:headerActions>

            <div class="grid max-h-96 gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($menuItems as $item)
                    <label
                        x-show="!itemQuery.trim() || @js(strtolower($item->name . ' ' . ($item->category?->name ?? ''))).includes(itemQuery.trim().toLowerCase())"
                        class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/35 px-3 py-2.5 text-xs transition hover:border-[#F6A9CA]"
                    >
                        <input
                            type="checkbox"
                            name="menu_item_ids[]"
                            value="{{ $item->id }}"
                            @checked(in_array($item->id, $selectedIds, false))
                            class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]"
                        >
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between gap-1.5">
                                <span class="truncate font-semibold text-[#24212A]">{{ $item->name }}</span>
                                <x-food-type-badge :type="$item->food_type" size="xs" :showIcon="false" />
                            </span>
                            <span class="block text-[11px] text-[#77717A]">{{ $item->category?->name }} · {{ $currency }}{{ number_format((float) $item->price, 2) }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </x-admin.card>
    </div>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('admin.offers.index') }}" class="admin-btn-secondary">Back to Offers</a>
        <button type="submit" class="admin-btn-accent px-6">Save Offer</button>
    </div>
</form>
@endsection
