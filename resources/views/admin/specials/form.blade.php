@extends('layouts.admin')

@section('heading', $special->exists ? 'Edit Today’s Special' : 'Add Today’s Special')

@section('breadcrumb')
    <a href="{{ route('admin.specials.index') }}" class="hover:text-[#85134B]">Today’s Specials</a>
    <span>/</span>
    <span class="text-[#85134B]">{{ $special->exists ? 'Edit' : 'Create' }}</span>
@endsection

@section('content')
@php
    $currency = config('kafe.currency', '₹');
@endphp

<form method="POST" action="{{ $special->exists ? route('admin.specials.update', $special) : route('admin.specials.store') }}" class="mx-auto max-w-3xl space-y-6">
    @csrf
    @if($special->exists) @method('PUT') @endif

    <x-admin.card title="Special Configuration" icon="star">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="admin-label">Select Menu Item</label>
                <select name="menu_item_id" required class="admin-select">
                    @foreach($menuItems as $item)
                        @php
                            $normType = \App\Models\MenuItem::normalizeFoodType($item->food_type);
                            $shortLabel = \App\Models\MenuItem::FOOD_TYPES[$normType]['short'] ?? 'VEG';
                        @endphp
                        <option value="{{ $item->id }}" @selected(old('menu_item_id', $special->menu_item_id) == $item->id)>
                            [{{ $shortLabel }}] {{ $item->name }} · {{ $currency }}{{ number_format((float) $item->price, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Display Title (optional)</label>
                <input name="title" maxlength="120" value="{{ old('title', $special->title) }}" placeholder="e.g., Chef's Special Pink Pasta" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Special Price (optional, {{ $currency }})</label>
                <input name="special_price" type="number" min="0" step="0.01" value="{{ old('special_price', $special->special_price) }}" placeholder="Leave blank for regular price" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Starts At (optional)</label>
                <input name="starts_at" type="datetime-local" value="{{ old('starts_at', $special->starts_at?->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Ends At (optional)</label>
                <input name="ends_at" type="datetime-local" value="{{ old('ends_at', $special->ends_at?->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 text-sm font-semibold text-[#24212A]">
                    <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $special->exists ? $special->is_active : true)) class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                    <span>Active &amp; highlighted on customer menu</span>
                </label>
            </div>
        </div>
    </x-admin.card>

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.specials.index') }}" class="admin-btn-secondary">Back to Specials</a>
        <button type="submit" class="admin-btn-accent px-6">Save Special</button>
    </div>
</form>
@endsection
