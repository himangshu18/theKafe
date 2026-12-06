@extends('layouts.admin')

@section('heading', 'Dashboard')

@section('content')
@php
    $user = auth()->user();
    $currency = config('kafe.currency', '₹');
@endphp

<div class="space-y-6">
    {{-- Brand Hero Banner (Matches Reference Screenshot) --}}
    <section class="relative overflow-hidden rounded-2xl border border-[#85134B]/20 bg-[#85134B] shadow-md">
        <img
            src="{{ asset('images/hero-banner.png') }}"
            alt="{{ config('kafe.name') }}"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-55"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#85134B] via-[#85134B]/90 to-[#85134B]/20"></div>
        <div class="relative flex flex-col justify-between gap-4 px-6 py-7 sm:flex-row sm:items-center sm:px-8 sm:py-8">
            <div class="flex items-center gap-4">
                <div class="hidden h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-[#F6A9CA] backdrop-blur-sm sm:flex">
                    <x-admin.icon name="coffee" class="h-7 w-7" />
                </div>
                <div>
                    <h2 class="font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        {{ config('kafe.name') }}
                    </h2>
                    <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-[#F6A9CA]">
                        Brewing Joy · Serving Memories
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                @if($user->canManageOrders())
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/25">
                        <x-admin.icon name="clipboard-list" class="h-4 w-4" />
                        <span>Live Order Queue</span>
                    </a>
                @endif
                @if($user->canManageMenu())
                    <a href="{{ route('admin.menu.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#E83287] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#A9165F]">
                        <x-admin.icon name="plus" class="h-4 w-4" />
                        <span>Manage Menu</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Urgent Unacknowledged Orders Strip --}}
    @if(($unacknowledgedOrdersCount ?? 0) > 0)
        <section class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border-2 border-[#E83287] bg-gradient-to-r from-[#FFF0F6] to-white px-5 py-4 shadow-sm">
            <div class="flex items-center gap-3.5">
                <span class="relative flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-[#E83287] text-white">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-xl bg-[#E83287] opacity-40"></span>
                    <x-admin.icon name="bell" class="relative h-5 w-5" />
                </span>
                <div>
                    <p class="text-sm font-extrabold text-[#85134B]">
                        {{ $unacknowledgedOrdersCount }} New {{ \Illuminate\Support\Str::plural('Order', $unacknowledgedOrdersCount) }} Awaiting Acknowledgement
                    </p>
                    <p class="text-xs text-[#77717A]">Review and acknowledge incoming orders to stop the repeating alert.</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.notifications.index', ['filter' => 'unacknowledged']) }}" class="admin-btn-accent py-2 text-xs">
                    Review Alerts ({{ $unacknowledgedOrdersCount }})
                </a>
            </div>
        </section>
    @endif

    {{-- Primary KPI Row --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @if($menuCount !== null)
            <x-admin.stat-card
                tone="pink"
                icon="utensils"
                watermark="utensils"
                label="Menu Items"
                :value="number_format($menuCount)"
                :subtext="$menuAddedThisWeek > 0 ? '↑ +' . $menuAddedThisWeek . ' added this week' : 'Active catalog'"
            />
        @endif

        @if($pendingBookings !== null)
            <x-admin.stat-card
                tone="amber"
                icon="calendar"
                watermark="calendar"
                label="Pending Bookings"
                :value="number_format($pendingBookings)"
                :subtext="$newBookingsToday > 0 ? '↑ +' . $newBookingsToday . ' new today' : 'Awaiting confirmation'"
            />
        @endif

        @if($pendingOrders !== null)
            <x-admin.stat-card
                tone="violet"
                icon="shopping-bag"
                watermark="hourglass"
                label="Orders Awaiting Action"
                :value="number_format($pendingOrders)"
                :href="route('admin.orders.index')"
                linkLabel="View Orders"
            />
        @endif

        @if($todayRevenue !== null)
            <x-admin.stat-card
                tone="emerald"
                icon="indian-rupee"
                watermark="coins"
                label="Today's Revenue"
                :value="$currency . number_format((float) $todayRevenue, 2)"
                :subtext="$revenueDeltaPercent !== null
                    ? (($revenueDeltaPercent >= 0 ? '↑ +' : '↓ ') . $revenueDeltaPercent . '% vs yesterday')
                    : (($todayOrdersCount ?? 0) . ' orders today')"
            />
        @endif
    </section>

    {{-- Main Split: Recent Orders (Left 8 cols) + Today's Overview & Status Distribution (Right 4 cols) --}}
    @if($recentOrders !== null)
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-12">
            {{-- Recent Orders Table --}}
            <div class="xl:col-span-8">
                <x-admin.card title="Recent Orders" icon="shopping-cart" padding="p-0">
                    <x-slot:headerActions>
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="relative">
                            <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#77717A]" />
                            <input
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Search order # or guest..."
                                class="w-44 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/60 py-1.5 pl-8 pr-3 text-xs text-[#24212A] placeholder-[#77717A]/70 focus:border-[#E83287] focus:bg-white focus:outline-none sm:w-56"
                            >
                        </form>
                        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#E83287] transition hover:text-[#85134B]">
                            <span>View All Orders</span>
                            <x-admin.icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </x-slot:headerActions>

                    @if($recentOrders->isEmpty())
                        <div class="p-6">
                            <x-admin.empty-state
                                icon="clipboard-list"
                                title="No orders found"
                                :description="$search ? 'Try clearing your search filter to see recent orders.' : 'New website and counter orders will appear here automatically.'"
                            />
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[700px] text-left text-sm">
                                <thead class="admin-table-head">
                                    <tr>
                                        <th class="px-5 py-3">Order #</th>
                                        <th class="px-3 py-3">Customer</th>
                                        <th class="px-3 py-3">Items</th>
                                        <th class="px-3 py-3">Total</th>
                                        <th class="px-3 py-3">Type</th>
                                        <th class="px-3 py-3">Time</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-5 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F1E3EA]">
                                    @foreach($recentOrders as $order)
                                        @php
                                            $itemQty = (int) ($order->items_sum_quantity ?? $order->items_count);
                                            $statusLabel = $order->status === 'submitted' ? 'Pending' : ucfirst($order->status);
                                        @endphp
                                        <tr class="transition hover:bg-[#FFF5F8]/50">
                                            <td class="px-5 py-3.5">
                                                <a
                                                    href="{{ route('admin.orders.show', $order) }}"
                                                    class="inline-flex items-center rounded-lg bg-[#FFF0F6] px-2.5 py-1 text-xs font-bold text-[#85134B] transition hover:bg-[#E83287] hover:text-white"
                                                >
                                                    {{ $order->public_ref ?? '#'.$order->id }}
                                                </a>
                                            </td>
                                            <td class="px-3 py-3.5">
                                                <p class="font-semibold text-[#24212A]">{{ $order->customer_name }}</p>
                                                <p class="text-xs text-[#77717A]">{{ $order->customer_phone }}</p>
                                            </td>
                                            <td class="px-3 py-3.5 text-xs font-medium text-[#77717A]">
                                                {{ $itemQty }} {{ \Illuminate\Support\Str::plural('item', $itemQty) }}
                                            </td>
                                            <td class="px-3 py-3.5 font-bold text-[#24212A]">
                                                {{ $currency }}{{ number_format((float) $order->total_amount, 2) }}
                                            </td>
                                            <td class="px-3 py-3.5">
                                                <x-admin.badge :variant="$order->order_type">
                                                    {{ str_replace('_', '-', ucfirst($order->order_type)) }}
                                                </x-admin.badge>
                                            </td>
                                            <td class="px-3 py-3.5 text-xs text-[#77717A]">
                                                {{ $order->created_at->diffForHumans() }}
                                            </td>
                                            <td class="px-3 py-3.5">
                                                <x-admin.badge :variant="$order->status" dot>
                                                    {{ $statusLabel }}
                                                </x-admin.badge>
                                            </td>
                                            <td class="px-5 py-3.5 text-right">
                                                <a
                                                    href="{{ route('admin.orders.show', $order) }}"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-[#F1E3EA] bg-white px-2.5 py-1 text-xs font-semibold text-[#24212A] transition hover:border-[#E83287] hover:text-[#85134B]"
                                                >
                                                    <x-admin.icon name="eye" class="h-3.5 w-3.5" />
                                                    <span>View</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($recentOrders->hasPages())
                            <div class="border-t border-[#F1E3EA] px-5 py-3">
                                {{ $recentOrders->links() }}
                            </div>
                        @endif
                    @endif
                </x-admin.card>
            </div>

            {{-- Right Column: Today's Overview & Order Status Distribution --}}
            <div class="space-y-6 xl:col-span-4">
                <x-admin.card title="Today's Overview" icon="bar-chart-3" padding="p-4 sm:p-5">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/60 px-3.5 py-2.5">
                            <span class="flex items-center gap-2.5 text-xs font-semibold text-[#24212A]">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FFF0F6] text-[#E83287]">
                                    <x-admin.icon name="clipboard-list" class="h-4 w-4" />
                                </span>
                                Today's Orders
                            </span>
                            <span class="text-sm font-bold text-[#24212A]">{{ $todayOrdersCount }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/60 px-3.5 py-2.5">
                            <span class="flex items-center gap-2.5 text-xs font-semibold text-[#24212A]">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-[#198754]">
                                    <x-admin.icon name="check-circle" class="h-4 w-4" />
                                </span>
                                Completed Orders
                            </span>
                            <span class="text-sm font-bold text-[#198754]">{{ $todayCompletedCount }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/60 px-3.5 py-2.5">
                            <span class="flex items-center gap-2.5 text-xs font-semibold text-[#24212A]">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                    <x-admin.icon name="utensils" class="h-4 w-4" />
                                </span>
                                Dine-in Orders
                            </span>
                            <span class="text-sm font-bold text-[#24212A]">{{ $todayDineInCount }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/60 px-3.5 py-2.5">
                            <span class="flex items-center gap-2.5 text-xs font-semibold text-[#24212A]">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-pink-50 text-[#85134B]">
                                    <x-admin.icon name="shopping-bag" class="h-4 w-4" />
                                </span>
                                Pickup &amp; Delivery
                            </span>
                            <span class="text-sm font-bold text-[#24212A]">{{ $todayPickupCount + $todayDeliveryCount }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-[#F6A9CA]/70 bg-gradient-to-r from-[#FFF0F6] to-white px-3.5 py-3">
                            <span class="flex items-center gap-2.5 text-xs font-bold text-[#85134B]">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#E83287] text-white">
                                    <x-admin.icon name="indian-rupee" class="h-4 w-4" />
                                </span>
                                Total Revenue
                            </span>
                            <span class="text-base font-extrabold text-[#85134B]">{{ $currency }}{{ number_format((float) $todayRevenue, 2) }}</span>
                        </div>
                    </div>

                    {{-- Order Status Distribution --}}
                    @if($statusDistribution !== [])
                        <div class="mt-5 border-t border-[#F1E3EA] pt-4">
                            <p class="mb-3 text-xs font-bold uppercase tracking-wider text-[#77717A]">Order Status Distribution</p>
                            <div class="space-y-2.5">
                                @foreach([
                                    'submitted' => ['label' => 'Pending', 'bar' => 'bg-amber-400'],
                                    'accepted' => ['label' => 'Accepted', 'bar' => 'bg-sky-500'],
                                    'preparing' => ['label' => 'Preparing', 'bar' => 'bg-orange-500'],
                                    'ready' => ['label' => 'Ready', 'bar' => 'bg-emerald-500'],
                                    'completed' => ['label' => 'Completed', 'bar' => 'bg-[#198754]'],
                                    'cancelled' => ['label' => 'Cancelled', 'bar' => 'bg-[#DC3545]'],
                                ] as $key => $meta)
                                    @php($stat = $statusDistribution[$key] ?? ['count' => 0, 'percent' => 0])
                                    <div>
                                        <div class="mb-1 flex items-center justify-between text-xs">
                                            <span class="font-medium text-[#24212A]">{{ $meta['label'] }}</span>
                                            <span class="font-semibold text-[#77717A]">{{ $stat['count'] }} ({{ $stat['percent'] }}%)</span>
                                        </div>
                                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#FFF5F8]">
                                            <div class="h-full rounded-full {{ $meta['bar'] }}" style="width: {{ $stat['percent'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </x-admin.card>
            </div>
        </section>
    @endif

    {{-- Quick Action Shortcuts Row (Matches Reference Bottom Strip) --}}
    <section>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
            @if($user->canManageMenu())
                <a href="{{ route('admin.menu.index', ['action' => 'add']) }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FFF0F6] text-[#E83287] transition group-hover:bg-[#E83287] group-hover:text-white">
                        <x-admin.icon name="plus" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">Add Menu Item</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FFF0F6] text-[#85134B] transition group-hover:bg-[#85134B] group-hover:text-white">
                        <x-admin.icon name="grid" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">Add Category</span>
                </a>
                <a href="{{ route('admin.combos.create') }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FFF0F6] text-[#E83287] transition group-hover:bg-[#E83287] group-hover:text-white">
                        <x-admin.icon name="sparkles" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">Create Combo</span>
                </a>
                <a href="{{ route('admin.offers.create') }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FFF0F6] text-[#85134B] transition group-hover:bg-[#85134B] group-hover:text-white">
                        <x-admin.icon name="percent" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">Add Offer</span>
                </a>
                <a href="{{ route('admin.specials.create') }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-50 text-[#E9A23B] transition group-hover:bg-[#E9A23B] group-hover:text-white">
                        <x-admin.icon name="star" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">Today's Special</span>
                </a>
            @endif

            @if($user->canManageBookings())
                <a href="{{ route('admin.bookings.index') }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-50 text-purple-600 transition group-hover:bg-purple-600 group-hover:text-white">
                        <x-admin.icon name="calendar" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">View Bookings</span>
                </a>
            @endif

            @if($user->canViewAccounting())
                <a href="{{ route('admin.accounting.index', ['section' => 'reports']) }}" class="admin-card group flex flex-col items-center justify-center gap-2.5 p-4 text-center transition hover:-translate-y-0.5 hover:border-[#F6A9CA]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-[#198754] transition group-hover:bg-[#198754] group-hover:text-white">
                        <x-admin.icon name="bar-chart-3" class="h-5 w-5" />
                    </span>
                    <span class="text-xs font-semibold text-[#24212A]">Sales Report</span>
                </a>
            @endif
        </div>
    </section>

    {{-- Secondary Row: Recent Bookings, Popular Menu Items, Today's Specials --}}
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @if($user->canManageBookings())
            <x-admin.card title="Recent Bookings" icon="calendar" padding="p-5">
                <x-slot:headerActions>
                    <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-[#E83287] hover:text-[#85134B]">View all →</a>
                </x-slot:headerActions>
                @if($recentBookings->isEmpty())
                    <p class="py-6 text-center text-xs text-[#77717A]">No party bookings yet.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recentBookings as $booking)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/40 px-3.5 py-2.5">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#24212A]">{{ $booking->customer_name }}</p>
                                    <p class="mt-0.5 text-[11px] text-[#77717A]">
                                        {{ $booking->event_date->format('d M') }} · {{ $booking->guest_count }} guests
                                    </p>
                                </div>
                                <x-admin.badge :variant="$booking->status">{{ ucfirst($booking->status) }}</x-admin.badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>
        @endif

        @if($user->canManageOrders())
            <x-admin.card title="Popular Menu Items" icon="trending-up" padding="p-5">
                @if($popularItems->isEmpty())
                    <p class="py-6 text-center text-xs text-[#77717A]">Order items will rank here as orders arrive.</p>
                @else
                    <div class="space-y-3">
                        @foreach($popularItems as $index => $item)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/40 px-3.5 py-2.5">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#FFF0F6] text-[11px] font-bold text-[#85134B]">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-[#24212A]">{{ $item->item_name }}</p>
                                        <p class="text-[11px] text-[#77717A]">{{ $item->total_qty }} ordered</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#85134B]">{{ $currency }}{{ number_format((float) $item->total_sales, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>
        @endif

        @if($user->canManageMenu())
            <x-admin.card title="Today's Specials" icon="star" padding="p-5">
                <x-slot:headerActions>
                    <a href="{{ route('admin.specials.index') }}" class="text-xs font-semibold text-[#E83287] hover:text-[#85134B]">Manage →</a>
                </x-slot:headerActions>
                @if($todaySpecials->isEmpty())
                    <p class="py-6 text-center text-xs text-[#77717A]">No active specials scheduled right now.</p>
                @else
                    <div class="space-y-3">
                        @foreach($todaySpecials as $special)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/40 px-3.5 py-2.5">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    @if($special->menuItem?->imageUrl())
                                        <img src="{{ $special->menuItem->imageUrl() }}" alt="" class="h-9 w-9 flex-shrink-0 rounded-lg object-cover">
                                    @else
                                        <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-amber-50 text-[#E9A23B]">
                                            <x-admin.icon name="star" class="h-4 w-4" />
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-[#24212A]">{{ $special->title ?: $special->menuItem?->name }}</p>
                                        <p class="text-[11px] text-[#77717A]">{{ $special->menuItem?->name }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#198754]">
                                    {{ $currency }}{{ number_format((float) ($special->special_price ?? $special->menuItem?->price ?? 0), 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>
        @endif
    </section>

    {{-- Recent Notifications Overview --}}
    <section>
        <x-admin.card title="Recent Notifications" icon="bell" padding="p-5">
            <x-slot:headerActions>
                <a href="{{ route('admin.notifications.index') }}" class="text-xs font-semibold text-[#E83287] hover:text-[#85134B]">Notification Centre →</a>
            </x-slot:headerActions>
            @if(($recentNotifications ?? collect())->isEmpty())
                <p class="py-4 text-center text-xs text-[#77717A]">No recent alerts recorded.</p>
            @else
                <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($recentNotifications as $notif)
                        @php($needsAck = $notif->requires_acknowledgement && $notif->acknowledged_at === null)
                        <div class="flex items-start justify-between gap-3 rounded-xl border px-3.5 py-3 {{ $needsAck ? 'border-[#E83287] bg-[#FFF0F6]/60' : ($notif->read_at ? 'border-[#F1E3EA] bg-white' : 'border-[#F6A9CA] bg-[#FFF5F8]/60') }}">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="h-2 w-2 rounded-full {{ $needsAck ? 'bg-[#E83287]' : ($notif->read_at ? 'bg-slate-300' : 'bg-[#85134B]') }}"></span>
                                    <p class="truncate text-xs font-bold text-[#24212A]">{{ $notif->title }}</p>
                                </div>
                                <p class="mt-1 line-clamp-2 text-[11px] text-[#77717A]">{{ $notif->message }}</p>
                                <p class="mt-1 text-[10px] text-[#77717A]/80">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                            @if($notif->data['order_id'] ?? null)
                                <a href="{{ route('admin.orders.show', $notif->data['order_id']) }}" class="whitespace-nowrap text-[11px] font-semibold text-[#85134B] hover:underline">View</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </x-admin.card>
    </section>
</div>
@endsection
