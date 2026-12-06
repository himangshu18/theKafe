@extends('layouts.admin')

@section('heading', 'Discounts & Offers')

@section('content')
@php
    $currency = config('kafe.currency', '₹');
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#77717A]">Manage fixed-amount and percentage discounts tied to specific menu items.</p>
        <a href="{{ route('admin.offers.create') }}" class="admin-btn-accent">
            <x-admin.icon name="plus" class="h-4 w-4" />
            <span>Create Offer</span>
        </a>
    </div>

    @if($offers->isEmpty())
        <x-admin.empty-state
            icon="percent"
            title="No offers configured yet"
            description="Create seasonal discounts or item-level deals to highlight on your menu."
        >
            <a href="{{ route('admin.offers.create') }}" class="admin-btn-accent">Create First Offer</a>
        </x-admin.empty-state>
    @else
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @foreach($offers as $offer)
                <article class="admin-card flex flex-col justify-between p-5 transition hover:border-[#F6A9CA]">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#E83287]">
                                    <x-admin.icon name="percent" class="h-5 w-5" />
                                </span>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-base font-bold text-[#24212A]">{{ $offer->name }}</h2>
                                        <x-admin.badge :variant="$offer->is_active ? 'active' : 'inactive'" dot>
                                            {{ $offer->is_active ? 'Active' : 'Inactive' }}
                                        </x-admin.badge>
                                    </div>
                                    <p class="mt-1 text-sm font-bold text-[#85134B]">
                                        @if($offer->discount_type === 'percentage')
                                            {{ number_format((float) $offer->discount_value, 0) }}% OFF
                                        @else
                                            {{ $currency }}{{ number_format((float) $offer->discount_value, 2) }} OFF
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($offer->description)
                            <p class="mt-3 text-xs text-[#77717A]">{{ $offer->description }}</p>
                        @endif

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach($offer->menuItems->take(5) as $item)
                                <span class="rounded-lg border border-[#F1E3EA] bg-[#FFF5F8]/60 px-2 py-0.5 text-[11px] font-medium text-[#24212A]">{{ $item->name }}</span>
                            @endforeach
                            @if($offer->menuItems->count() > 5)
                                <span class="rounded-lg bg-[#FFF0F6] px-2 py-0.5 text-[11px] font-semibold text-[#85134B]">+{{ $offer->menuItems->count() - 5 }} more</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#F1E3EA] pt-3">
                        <span class="text-xs text-[#77717A]">
                            {{ $offer->starts_at?->format('d M Y') ?? 'Anytime' }} – {{ $offer->ends_at?->format('d M Y') ?? 'No expiry' }}
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.offers.edit', $offer) }}" class="admin-btn-secondary py-1.5 text-xs">
                                <x-admin.icon name="edit" class="h-3.5 w-3.5" />
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.offers.destroy', $offer) }}" onsubmit="return confirm('Remove this offer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn-danger py-1.5">
                                    <x-admin.icon name="trash-2" class="h-3.5 w-3.5" />
                                    <span>Remove</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($offers->hasPages())
            <div>{{ $offers->links() }}</div>
        @endif
    @endif
</div>
@endsection
