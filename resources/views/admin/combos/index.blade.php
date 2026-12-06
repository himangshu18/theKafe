@extends('layouts.admin')

@section('heading', 'Combos & Meal Builder')

@section('content')
@php
    $currency = config('kafe.currency', '₹');
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#77717A]">Configure curated meals such as Meal for Two, Meal for Three, Family Meals, and combo offers.</p>
        <a href="{{ route('admin.combos.create') }}" class="admin-btn-accent">
            <x-admin.icon name="plus" class="h-4 w-4" />
            <span>Create Combo</span>
        </a>
    </div>

    @if($combos->isEmpty())
        <x-admin.empty-state
            icon="sparkles"
            title="No combos created yet"
            description="Build customizable meal bundles and combo offers from your available menu items."
        >
            <a href="{{ route('admin.combos.create') }}" class="admin-btn-accent">Create First Combo</a>
        </x-admin.empty-state>
    @else
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            @foreach($combos as $combo)
                @php
                    $comboImage = $combo->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($combo->image_path) : null;
                    $foodSummary = $combo->foodTypeSummary();
                @endphp
                <article class="admin-card flex flex-col justify-between overflow-hidden transition hover:border-[#F6A9CA]">
                    <div class="p-5 sm:p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                @if($comboImage)
                                    <img src="{{ $comboImage }}" alt="{{ $combo->name }}" class="h-14 w-14 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                                @else
                                    <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#E83287]">
                                        <x-admin.icon name="sparkles" class="h-6 w-6" />
                                    </span>
                                @endif
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-base font-bold text-[#24212A]">{{ $combo->name }}</h2>
                                        @if($foodSummary['classification'])
                                            <x-food-type-badge :type="$foodSummary['classification']" size="xs" />
                                        @endif
                                        <x-admin.badge :variant="$combo->is_active ? 'active' : 'inactive'" dot>
                                            {{ $combo->is_active ? 'Active' : 'Inactive' }}
                                        </x-admin.badge>
                                        <x-admin.badge variant="pink">{{ $combo->kind === 'meal' ? 'Meal Bundle' : 'Combo Offer' }}</x-admin.badge>
                                    </div>
                                    <p class="mt-1 text-lg font-extrabold text-[#85134B]">{{ $currency }}{{ number_format((float) $combo->price, 2) }}</p>
                                    @if($combo->description)
                                        <p class="mt-1 text-xs text-[#77717A]">{{ $combo->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                            @foreach($combo->groups as $group)
                                <div class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 p-3 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-[#24212A]">{{ $group->name }}</p>
                                        <span class="rounded-md bg-white px-1.5 py-0.5 text-[10px] font-semibold text-[#85134B]">
                                            {{ $group->min_select }}–{{ $group->max_select }} · ×{{ $group->included_quantity }}
                                        </span>
                                    </div>
                                    <ul class="mt-2 space-y-1">
                                        @foreach($group->eligibleItems as $eligibleItem)
                                            <li class="flex items-center justify-between gap-2 text-[#77717A]">
                                                <span class="truncate">{{ $eligibleItem->name }}</span>
                                                <x-food-type-badge :type="$eligibleItem->food_type" size="xs" :showIcon="false" />
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-[#F1E3EA] bg-[#FFF5F8]/40 px-5 py-3">
                        <span class="text-xs text-[#77717A]">
                            @if($combo->starts_at || $combo->ends_at)
                                {{ $combo->starts_at?->format('d M') ?? 'Now' }} – {{ $combo->ends_at?->format('d M Y') ?? 'Ongoing' }}
                            @else
                                Always available when active
                            @endif
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.combos.edit', $combo) }}" class="admin-btn-secondary py-1.5 text-xs">
                                <x-admin.icon name="edit" class="h-3.5 w-3.5" />
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.combos.destroy', $combo) }}" onsubmit="return confirm('Remove this combo?')">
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

        @if($combos->hasPages())
            <div>{{ $combos->links() }}</div>
        @endif
    @endif
</div>
@endsection
