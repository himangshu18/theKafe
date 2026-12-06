@extends('layouts.admin')

@section('heading', 'Notification Centre')

@section('content')
@php
    $tabs = [
        'all' => ['label' => 'All', 'count' => $counts['all'] ?? 0],
        'unread' => ['label' => 'Unread', 'count' => $counts['unread'] ?? 0],
        'unacknowledged' => ['label' => 'Needs Ack', 'count' => $counts['unacknowledged'] ?? 0],
        'new_order' => ['label' => 'New Orders', 'count' => $counts['new_order'] ?? 0],
        'bookings' => ['label' => 'Bookings', 'count' => $counts['bookings'] ?? 0],
        'cancelled' => ['label' => 'Cancellations', 'count' => $counts['cancelled'] ?? 0],
        'status_update' => ['label' => 'Updates', 'count' => $counts['status_update'] ?? 0],
        'system' => ['label' => 'System', 'count' => $counts['system'] ?? 0],
    ];
@endphp

<div class="space-y-6">
    {{-- Top Tabs & Bulk Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @foreach($tabs as $key => $meta)
                <a
                    href="{{ route('admin.notifications.index', array_filter(['filter' => $key !== 'all' ? $key : null, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'q' => $search ?: null])) }}"
                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ ($filter ?? 'all') === $key ? 'border-[#E83287] bg-[#85134B] text-white' : 'border-[#F1E3EA] bg-white text-[#77717A] hover:border-[#F6A9CA] hover:text-[#24212A]' }}"
                >
                    <span>{{ $meta['label'] }}</span>
                    @if($meta['count'] > 0)
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ ($filter ?? 'all') === $key ? 'bg-white/20 text-white' : 'bg-[#FFF0F6] text-[#85134B]' }}">
                            {{ $meta['count'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        @if(($unreadCount ?? 0) > 0)
            <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="admin-btn-secondary py-2 text-xs">
                    <x-admin.icon name="check" class="h-3.5 w-3.5" />
                    <span>Mark all as read</span>
                </button>
            </form>
        @endif
    </div>

    {{-- Search & Date Filter --}}
    <x-admin.card padding="p-4">
        <form method="GET" action="{{ route('admin.notifications.index') }}" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="hidden" name="filter" value="{{ $filter ?? 'all' }}">
            <div>
                <label class="admin-label">Search Notifications</label>
                <div class="relative">
                    <x-admin.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#77717A]" />
                    <input type="search" name="q" value="{{ $search }}" placeholder="Order ref, guest, message..." class="admin-input pl-10">
                </div>
            </div>
            <div>
                <label class="admin-label">From Date</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">To Date</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="admin-input">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="admin-btn-primary flex-1">Apply Filter</button>
                @if(($filter ?? 'all') !== 'all' || $dateFrom || $dateTo || $search)
                    <a href="{{ route('admin.notifications.index') }}" class="admin-btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </x-admin.card>

    {{-- Notification List --}}
    <div class="space-y-3">
        @forelse($notifications as $notification)
            @php
                $isUnread = $notification->read_at === null;
                $needsAck = $notification->requires_acknowledgement && $notification->acknowledged_at === null;
                $isCancelled = str_contains($notification->type, 'cancelled');
                $isBooking = str_contains($notification->type, 'booking');
                $isNewOrder = $notification->type === 'new_order';
                $orderId = $notification->data['order_id'] ?? null;
                $bookingId = $notification->data['booking_id'] ?? null;
                $publicRef = $notification->data['public_ref'] ?? null;
            @endphp
            <article class="admin-card flex flex-wrap items-start justify-between gap-4 p-5 transition {{ $needsAck ? 'border-[#E83287] bg-gradient-to-r from-[#FFF0F6]/80 to-white ring-1 ring-[#E83287]/15' : ($isUnread ? 'border-[#F6A9CA] bg-gradient-to-r from-[#FFF5F8]/70 to-white' : 'opacity-85') }}">
                <div class="flex items-start gap-3.5">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl {{ $isCancelled ? 'bg-rose-50 text-[#DC3545]' : ($isBooking ? 'bg-amber-50 text-[#E9A23B]' : ($isNewOrder ? 'bg-[#E83287] text-white' : 'bg-[#FFF0F6] text-[#85134B]')) }}">
                        <x-admin.icon :name="$isCancelled ? 'x-circle' : ($isBooking ? 'calendar' : 'clipboard-list')" class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-admin.badge :variant="$isCancelled ? 'danger' : ($isNewOrder ? 'pink' : ($isBooking ? 'warning' : 'neutral'))">
                                {{ strtoupper(str_replace('_', ' ', $notification->type)) }}
                            </x-admin.badge>
                            <h2 class="text-sm font-bold text-[#24212A]">{{ $notification->title }}</h2>
                            @if($publicRef)
                                <span class="rounded-md bg-[#FFF5F8] px-2 py-0.5 text-[11px] font-bold text-[#85134B]">{{ $publicRef }}</span>
                            @elseif($bookingId)
                                <span class="rounded-md bg-[#FFF5F8] px-2 py-0.5 text-[11px] font-bold text-[#85134B]">Booking #{{ $bookingId }}</span>
                            @endif
                            @if($needsAck)
                                <x-admin.badge variant="pink" dot>Awaiting Acknowledgement</x-admin.badge>
                            @elseif($notification->acknowledged_at)
                                <x-admin.badge variant="success">
                                    Acknowledged {{ $notification->acknowledged_at->diffForHumans() }}
                                </x-admin.badge>
                            @endif
                            @if($isUnread)
                                <x-admin.badge variant="warning" dot>Unread</x-admin.badge>
                            @endif
                        </div>
                        <p class="mt-1.5 text-sm text-[#77717A]">{{ $notification->message }}</p>
                        <p class="mt-2 flex items-center gap-1.5 text-xs text-[#77717A]/80">
                            <x-admin.icon name="clock" class="h-3.5 w-3.5" />
                            <span>{{ $notification->created_at->format('d M Y, h:i A') }} · {{ $notification->created_at->diffForHumans() }}</span>
                            @if($notification->acknowledgedBy)
                                <span>· Acknowledged by {{ $notification->acknowledgedBy->name }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($orderId)
                        <a href="{{ route('admin.orders.show', $orderId) }}" class="admin-btn-secondary py-1.5 text-xs">
                            <x-admin.icon name="eye" class="h-3.5 w-3.5" />
                            <span>View Order</span>
                        </a>
                    @elseif($bookingId)
                        <a href="{{ route('admin.bookings.index') }}" class="admin-btn-secondary py-1.5 text-xs">
                            <x-admin.icon name="calendar" class="h-3.5 w-3.5" />
                            <span>View Bookings</span>
                        </a>
                    @endif

                    @if($needsAck)
                        <form method="POST" action="{{ route('admin.notifications.acknowledge', $notification) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="admin-btn-accent py-1.5 text-xs">
                                <x-admin.icon name="check-circle" class="h-3.5 w-3.5" />
                                <span>Acknowledge</span>
                            </button>
                        </form>
                    @endif

                    @unless($notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="admin-btn-primary py-1.5 text-xs">
                                <x-admin.icon name="check" class="h-3.5 w-3.5" />
                                <span>Mark read</span>
                            </button>
                        </form>
                    @endunless
                </div>
            </article>
        @empty
            <x-admin.empty-state
                icon="bell"
                title="No notifications match your filters"
                description="Order alerts, cancellations, and party booking updates are preserved here."
            />
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="pt-2">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
