@extends('layouts.admin')

@section('heading', 'Today’s Specials')

@section('content')
@php
    $currency = config('kafe.currency', '₹');
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#77717A]">Highlight chef specials with optional promotional pricing and scheduled availability.</p>
        <a href="{{ route('admin.specials.create') }}" class="admin-btn-accent">
            <x-admin.icon name="plus" class="h-4 w-4" />
            <span>Add Today’s Special</span>
        </a>
    </div>

    @if($specials->isEmpty())
        <x-admin.empty-state
            icon="star"
            title="No specials configured yet"
            description="Feature a signature dish or drink as Today's Special with optional special pricing."
        >
            <a href="{{ route('admin.specials.create') }}" class="admin-btn-accent">Add First Special</a>
        </x-admin.empty-state>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($specials as $special)
                <article class="admin-card flex flex-col justify-between overflow-hidden transition hover:border-[#F6A9CA]">
                    <div class="p-5">
                        <div class="flex items-start gap-3.5">
                            @if($special->menuItem?->imageUrl())
                                <img src="{{ $special->menuItem->imageUrl() }}" alt="{{ $special->menuItem->name }}" class="h-14 w-14 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                            @else
                                <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-xl bg-amber-50 text-[#E9A23B]">
                                    <x-admin.icon name="star" class="h-6 w-6" />
                                </span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                                        <h2 class="truncate text-base font-bold text-[#24212A]">{{ $special->title ?: $special->menuItem?->name }}</h2>
                                        @if($special->menuItem)
                                            <x-food-type-badge :type="$special->menuItem->food_type" size="xs" />
                                        @endif
                                    </div>
                                    <x-admin.badge :variant="$special->is_active ? 'active' : 'inactive'" dot>
                                        {{ $special->is_active ? 'Active' : 'Inactive' }}
                                    </x-admin.badge>
                                </div>
                                <p class="mt-0.5 text-xs text-[#77717A]">Menu item: {{ $special->menuItem?->name }}</p>
                                <div class="mt-2 flex items-baseline gap-2">
                                    @if($special->special_price !== null)
                                        <span class="text-lg font-extrabold text-[#198754]">{{ $currency }}{{ number_format((float) $special->special_price, 2) }}</span>
                                        @if($special->menuItem)
                                            <span class="text-xs text-[#77717A] line-through">{{ $currency }}{{ number_format((float) $special->menuItem->price, 2) }}</span>
                                        @endif
                                    @else
                                        <span class="text-sm font-bold text-[#24212A]">{{ $currency }}{{ number_format((float) ($special->menuItem?->price ?? 0), 2) }}</span>
                                        <span class="text-[11px] text-[#77717A]">Standard price</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <p class="mt-3 text-xs text-[#77717A]">
                            Window: {{ $special->starts_at?->format('d M, h:i A') ?? 'Immediate' }} – {{ $special->ends_at?->format('d M, h:i A') ?? 'No end' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-[#F1E3EA] bg-[#FFF5F8]/40 px-5 py-3">
                        <a href="{{ route('admin.specials.edit', $special) }}" class="admin-btn-secondary py-1.5 text-xs">
                            <x-admin.icon name="edit" class="h-3.5 w-3.5" />
                            <span>Edit</span>
                        </a>
                        <form method="POST" action="{{ route('admin.specials.destroy', $special) }}" onsubmit="return confirm('Remove this special?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="admin-btn-danger py-1.5">
                                <x-admin.icon name="trash-2" class="h-3.5 w-3.5" />
                                <span>Remove</span>
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if($specials->hasPages())
            <div>{{ $specials->links() }}</div>
        @endif
    @endif
</div>
@endsection
