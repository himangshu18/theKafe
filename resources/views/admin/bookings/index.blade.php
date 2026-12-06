@extends('layouts.admin')

@section('heading', 'Party Bookings')

@section('content')
@php
    $tabs = [
        '' => ['label' => 'All Bookings', 'count' => $totalBookingsCount, 'tone' => 'pink'],
        'pending' => ['label' => 'Pending', 'count' => $statusCounts['pending'] ?? 0, 'tone' => 'amber'],
        'confirmed' => ['label' => 'Confirmed', 'count' => $statusCounts['confirmed'] ?? 0, 'tone' => 'violet'],
        'completed' => ['label' => 'Completed', 'count' => $statusCounts['completed'] ?? 0, 'tone' => 'emerald'],
        'cancelled' => ['label' => 'Cancelled', 'count' => $statusCounts['cancelled'] ?? 0, 'tone' => 'white'],
    ];
@endphp

<div class="space-y-6">
    {{-- Overview Filter Cards --}}
    <section class="grid grid-cols-2 gap-3 sm:grid-cols-5">
        @foreach($tabs as $key => $tab)
            <a
                href="{{ route('admin.bookings.index', array_filter(['status' => $key ?: null, 'q' => $search ?: null])) }}"
                class="rounded-2xl border p-4 transition {{ ($activeStatus ?? '') === $key ? 'border-[#E83287] bg-gradient-to-br from-[#FFF0F6] to-white shadow-sm' : 'border-[#F1E3EA] bg-white hover:border-[#F6A9CA]' }}"
            >
                <p class="text-xs font-semibold text-[#77717A]">{{ $tab['label'] }}</p>
                <p class="mt-1.5 text-2xl font-bold text-[#24212A]">{{ $tab['count'] }}</p>
            </a>
        @endforeach
    </section>

    {{-- Search Bar --}}
    <x-admin.card padding="p-4">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-center gap-3">
            @if($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <div class="relative min-w-[220px] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#77717A]" />
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search guest name, mobile number, or email..."
                    class="admin-input pl-10"
                >
            </div>
            <button type="submit" class="admin-btn-primary">Search</button>
            @if($activeStatus || $search)
                <a href="{{ route('admin.bookings.index') }}" class="admin-btn-secondary">Reset</a>
            @endif
        </form>
    </x-admin.card>

    {{-- Bookings Table --}}
    @if($bookings->isEmpty())
        <x-admin.empty-state
            icon="calendar"
            title="No party bookings found"
            description="Customer booking inquiries from the website will appear here for confirmation."
        />
    @else
        <x-admin.card padding="p-0">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="admin-table-head">
                        <tr>
                            <th class="px-5 py-3.5">Guest &amp; Contact</th>
                            <th class="px-4 py-3.5">Occasion</th>
                            <th class="px-4 py-3.5">Event Date &amp; Time</th>
                            <th class="px-4 py-3.5">Guests</th>
                            <th class="px-4 py-3.5">Notes</th>
                            <th class="px-5 py-3.5 text-right">Booking Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1E3EA]">
                        @foreach($bookings as $booking)
                            <tr class="align-top transition hover:bg-[#FFF5F8]/50">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-[#24212A]">{{ $booking->customer_name }}</p>
                                    <p class="mt-0.5 text-xs text-[#77717A]">{{ $booking->customer_phone }}</p>
                                    @if($booking->customer_email)
                                        <p class="text-xs text-[#77717A]">{{ $booking->customer_email }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <x-admin.badge variant="pink">
                                        {{ config('kafe.party_types.'.$booking->party_type, ucfirst($booking->party_type)) }}
                                    </x-admin.badge>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-[#24212A]">{{ $booking->event_date->format('d M Y') }}</p>
                                    <p class="text-xs text-[#77717A]">{{ config('kafe.booking_time_slots.'.$booking->event_time, $booking->event_time) }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-[#FFF5F8] px-2.5 py-1 text-xs font-bold text-[#85134B]">
                                        <x-admin.icon name="users" class="h-3.5 w-3.5" />
                                        {{ $booking->guest_count }}
                                    </span>
                                </td>
                                <td class="max-w-xs px-4 py-4 text-xs text-[#77717A]">
                                    @if($booking->message)
                                        <p class="line-clamp-2">{{ $booking->message }}</p>
                                    @else
                                        <span class="text-[#77717A]/60">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex flex-col items-end gap-1.5">
                                        <x-admin.badge :variant="$booking->status" dot>{{ ucfirst($booking->status) }}</x-admin.badge>
                                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="admin-select py-1.5 text-xs">
                                                @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $status)
                                                    <option value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-admin.card>

        @if($bookings->hasPages())
            <div>{{ $bookings->links() }}</div>
        @endif
    @endif
</div>
@endsection
