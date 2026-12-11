@extends('layouts.admin')

@section('heading', 'Order Queue')

@section('content')
@php
    $currency = config('kafe.currency', '₹');
    $statusTabs = [
        '' => ['label' => 'All Orders', 'count' => $totalOrdersCount],
        'submitted' => ['label' => 'New Order', 'count' => $statusCounts['submitted'] ?? 0],
        'accepted' => ['label' => 'Accepted', 'count' => $statusCounts['accepted'] ?? 0],
        'preparing' => ['label' => 'Preparing', 'count' => $statusCounts['preparing'] ?? 0],
        'ready' => ['label' => 'Ready', 'count' => $statusCounts['ready'] ?? 0],
        'completed' => ['label' => 'Completed', 'count' => $statusCounts['completed'] ?? 0],
        'cancelled' => ['label' => 'Cancelled', 'count' => $statusCounts['cancelled'] ?? 0],
    ];
@endphp

<div
    x-data="{
        liveBanner: false,
        liveMessage: '',
        activeStatus: @js($activeStatus),
        statusCounts: @js($statusCounts),
        totalOrdersCount: @js($totalOrdersCount),
        copiedRef: null,
        cancelModalOpen: false,
        cancelOrderUrl: '',
        cancelOrderRef: '',
        cancelNote: '',
        cancelError: null,
        cancelCallback: null,
        cancelling: false,
        countFor(status) {
            return status === '' ? this.totalOrdersCount : Number(this.statusCounts[status] || 0);
        },
        syncOrderStatus({ previousStatus, status }) {
            if (previousStatus === status) return;
            this.statusCounts[previousStatus] = Math.max(0, Number(this.statusCounts[previousStatus] || 0) - 1);
            this.statusCounts[status] = Number(this.statusCounts[status] || 0) + 1;
        },
        copyRef(ref) {
            if (!ref) return;
            navigator.clipboard?.writeText(ref).then(() => {
                this.copiedRef = ref;
                window.setTimeout(() => {
                    if (this.copiedRef === ref) this.copiedRef = null;
                }, 2000);
            }).catch(() => {});
        },
        openCancelModal(url, ref, onCancelled = null) {
            this.cancelOrderUrl = url;
            this.cancelOrderRef = ref;
            this.cancelNote = '';
            this.cancelError = null;
            this.cancelCallback = onCancelled;
            this.cancelModalOpen = true;
        },
        async submitCancelModal() {
            if (!this.cancelOrderUrl || this.cancelling) return;
            this.cancelling = true;
            try {
                const token = document.querySelector('meta[name=&quot;csrf-token&quot;]')?.getAttribute('content');
                const response = await fetch(this.cancelOrderUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token ?? '',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        status: 'cancelled',
                        note: this.cancelNote || null,
                    }),
                });
                if (!response.ok) {
                    this.cancelError = 'Could not cancel this order. Please try again.';
                    return;
                }
                const data = await response.json();
                if (typeof this.cancelCallback === 'function') {
                    this.cancelCallback(data);
                }
                this.cancelModalOpen = false;
            } catch (error) {
                console.error('Order cancellation failed.', error);
                this.cancelError = 'Network error while cancelling this order. Please try again.';
            } finally {
                this.cancelling = false;
            }
        }
    }"
    @kafe:order-status-changed.window="syncOrderStatus($event.detail)"
    @kafe:new-notifications.window="
        const hasOrderEvent = $event.detail.some(n => n.type === 'new_order' || n.type.startsWith('order_'));
        if (hasOrderEvent) {
            liveBanner = true;
            liveMessage = $event.detail[0].message || 'Order queue updated.';
        }
    "
    class="space-y-5"
>
    {{-- Live New Order Banner --}}
    <div
        x-cloak
        x-show="liveBanner"
        x-transition
        class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#E91E63] bg-gradient-to-r from-[#FFF0F6] to-white px-5 py-3.5 shadow-sm"
    >
        <div class="flex items-center gap-3">
            <span class="relative flex h-3 w-3">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#E91E63] opacity-75"></span>
                <span class="relative inline-flex h-3 w-3 rounded-full bg-[#E91E63]"></span>
            </span>
            <div>
                <p class="text-sm font-bold text-[#8A1450]">Live Order Update Received</p>
                <p class="text-xs text-[#77717A]" x-text="liveMessage"></p>
            </div>
        </div>
        <a href="{{ request()->fullUrl() }}" class="admin-btn-accent py-2 text-xs">
            <x-admin.icon name="refresh-cw" class="h-3.5 w-3.5" />
            <span>Refresh Queue</span>
        </a>
    </div>

    {{-- Status Filter Tabs --}}
    <section class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
        @foreach($statusTabs as $key => $tab)
            <a
                href="{{ route('admin.orders.index', array_filter(['status' => $key ?: null, 'order_type' => $activeOrderType, 'q' => $search ?: null])) }}"
                class="rounded-2xl border p-3.5 transition {{ ($activeStatus ?? '') === $key ? 'border-[#8A1450] bg-gradient-to-br from-[#FFF0F6] to-white shadow-sm' : 'border-slate-200/90 bg-white hover:border-[#F6A9CA]' }}"
            >
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] font-semibold text-[#64748B]">{{ $tab['label'] }}</span>
                    @if($key === 'submitted' && $tab['count'] > 0)
                        <span class="h-2 w-2 animate-pulse rounded-full bg-[#E91E63]"></span>
                    @endif
                </div>
                <p class="mt-1 text-xl font-extrabold text-[#24212A]" x-text="countFor(@js($key))">{{ $tab['count'] }}</p>
            </a>
        @endforeach
    </section>

    {{-- Search & Filter Bar --}}
    <x-admin.card padding="p-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-3">
            @if($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <div class="relative min-w-[220px] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#77717A]" />
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search by order ref, customer name, or phone..."
                    class="admin-input pl-10"
                >
            </div>
            <select name="order_type" class="admin-select w-full sm:w-44">
                <option value="">All Order Types</option>
                <option value="dine_in" @selected($activeOrderType === 'dine_in')>Dine-in</option>
                <option value="pickup" @selected($activeOrderType === 'pickup')>Pickup</option>
                <option value="delivery" @selected($activeOrderType === 'delivery')>Delivery</option>
            </select>
            <button type="submit" class="admin-btn-primary">Apply Filters</button>
            @if($activeStatus || $activeOrderType || $search)
                <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary">Reset</a>
            @endif
        </form>
    </x-admin.card>

    {{-- Order Queue Cards --}}
    <div class="space-y-4">
        @forelse($orders as $order)
            @php
                $totalItemsQty = (int) $order->items->sum('quantity');
                $dietaryCounts = ['veg' => 0, 'non_veg' => 0, 'egg' => 0, 'mixed' => 0];
                foreach ($order->items as $orderItem) {
                    $resolvedType = $orderItem->menuItem
                        ? \App\Models\MenuItem::normalizeFoodType($orderItem->menuItem->food_type)
                        : ($orderItem->combo ? ($orderItem->combo->foodTypeSummary()['classification'] ?? null) : null);
                    if ($resolvedType && array_key_exists($resolvedType, $dietaryCounts)) {
                        $dietaryCounts[$resolvedType] += (int) $orderItem->quantity;
                    }
                }
                $hasDietarySummary = array_sum($dietaryCounts) > 0;
                $orderRef = $order->public_ref ?? '#'.$order->id;
            @endphp

            <article
                x-show="!activeStatus || status === activeStatus"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                x-data="{
                    status: @js($order->status),
                    nextStatuses: @js($order->next_statuses ?? []),
                    loadingStatus: null,
                    statusError: null,
                    accentBorderColor() {
                        const colors = {
                            submitted: '#E91E63',
                            accepted: '#2563EB',
                            preparing: '#9333EA',
                            ready: '#16A34A',
                            completed: '#64748B',
                            cancelled: '#DC2626',
                        };
                        return colors[this.status] || '#64748B';
                    },
                    statusBadgeStyle() {
                        const styles = {
                            submitted: 'bg-[#FEE2E2] text-[#DC2626] border-[#FECACA]',
                            accepted: 'bg-[#DBEAFE] text-[#2563EB] border-[#BFDBFE]',
                            preparing: 'bg-[#F3E8FF] text-[#9333EA] border-[#E9D5FF]',
                            ready: 'bg-[#DCFCE7] text-[#16A34A] border-[#BBF7D0]',
                            completed: 'bg-[#F1F5F9] text-[#475569] border-[#CBD5E1]',
                            cancelled: 'bg-[#FEE2E2] text-[#DC2626] border-[#FECACA]',
                        };
                        return styles[this.status] || 'bg-slate-100 text-slate-700 border-slate-200';
                    },
                    statusLabel() {
                        const labels = {
                            submitted: 'New Order',
                            accepted: 'Accepted',
                            preparing: 'Preparing',
                            ready: 'Ready',
                            completed: 'Completed',
                            cancelled: 'Cancelled',
                        };
                        return labels[this.status] || this.status;
                    },
                    transitionLabel(target) {
                        const labels = {
                            accepted: 'Accept Order',
                            preparing: 'Start Preparing',
                            ready: 'Mark Ready',
                            completed: 'Complete Order',
                        };
                        return labels[target] || target;
                    },
                    applyStatus(data) {
                        const previousStatus = this.status;
                        this.status = data.status;
                        this.nextStatuses = data.next_statuses || [];
                        window.dispatchEvent(new CustomEvent('kafe:order-status-changed', {
                            detail: { previousStatus, status: this.status },
                        }));
                    },
                    async changeStatus(targetStatus) {
                        if (this.loadingStatus) return;
                        this.loadingStatus = targetStatus;
                        this.statusError = null;
                        try {
                            const token = document.querySelector('meta[name=&quot;csrf-token&quot;]')?.getAttribute('content');
                            const response = await fetch(@js(route('admin.orders.status', $order)), {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': token ?? '',
                                },
                                credentials: 'same-origin',
                                body: JSON.stringify({ status: targetStatus }),
                            });
                            if (!response.ok) {
                                this.statusError = 'Could not update status. Please try again.';
                                return;
                            }
                            const data = await response.json();
                            this.applyStatus(data);
                        } catch (err) {
                            this.statusError = 'Network error while updating status.';
                        } finally {
                            this.loadingStatus = null;
                        }
                    }
                }"
                :style="`border-left-color: ${accentBorderColor()};`"
                class="rounded-[16px] border border-[#E2E8F0] border-l-[5px] bg-white px-4 py-3.5 shadow-[0_2px_10px_rgba(15,23,42,0.04)] transition-colors"
            >
                {{-- 2. ORDER HEADER --}}
                <div class="flex flex-col gap-2.5 sm:flex-row sm:items-start sm:justify-between sm:gap-3">
                    <div class="min-w-0 flex-1 space-y-1.5">
                        {{-- Badges Row --}}
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                            <button
                                type="button"
                                @click="copyRef(@js($orderRef))"
                                class="inline-flex h-6 max-w-full items-center gap-1.5 rounded-[7px] bg-[#8A1450] px-2.5 text-[11px] font-bold tracking-wide text-white transition hover:bg-[#A9165F] sm:text-[11.5px]"
                                title="Copy Order ID"
                            >
                                <span class="truncate">#{{ $orderRef }}</span>
                                <x-admin.icon name="copy" class="h-3 w-3 flex-shrink-0 text-white/90" />
                            </button>
                            <span
                                x-cloak
                                x-show="copiedRef === @js($orderRef)"
                                class="rounded-full bg-[#DCFCE7] px-2 py-0.5 text-[10.5px] font-bold text-[#15803D]"
                            >
                                Copied!
                            </span>

                            {{-- Dynamic Order Status Badge --}}
                            <span
                                class="inline-flex h-[22px] items-center gap-1.5 rounded-full border px-2.5 text-[11px] font-semibold"
                                :class="statusBadgeStyle()"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                <span x-text="statusLabel()">{{ $order->status === 'submitted' ? 'New Order' : ucfirst($order->status) }}</span>
                            </span>

                            {{-- Pickup / Delivery / Dine-in Badge --}}
                            @php
                                $orderTypeBadge = match ($order->order_type) {
                                    'delivery' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                    'dine_in' => 'bg-pink-50 text-[#8A1450] border-pink-200/80',
                                    default => 'bg-[#F3E8FF] text-[#7E22CE] border-[#E9D5FF]',
                                };
                            @endphp
                            <span class="inline-flex h-[22px] items-center gap-1 rounded-full border px-2.5 text-[11px] font-semibold {{ $orderTypeBadge }}">
                                <x-admin.icon name="shopping-bag" class="h-3 w-3" />
                                <span>{{ str_replace('_', '-', ucfirst($order->order_type)) }}</span>
                            </span>

                            {{-- Payment Status Badge --}}
                            @php
                                $paymentBadge = match ($order->payment_status) {
                                    'paid' => 'bg-[#DCFCE7] text-[#15803D] border-[#BBF7D0]',
                                    'partial' => 'bg-[#FEF3C7] text-[#B45309] border-[#FDE68A]',
                                    default => 'bg-[#FFEDD5] text-[#C2410C] border-[#FED7AA]',
                                };
                            @endphp
                            <span class="inline-flex h-[22px] items-center rounded-full border px-2.5 text-[11px] font-semibold {{ $paymentBadge }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>

                        {{-- Customer Info --}}
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-0.5 pt-0.5 text-[13px] text-[#24212A]">
                            <span class="inline-flex items-center gap-1.5 font-bold">
                                <x-admin.icon name="user" class="h-3.5 w-3.5 text-slate-500" />
                                <span>{{ $order->customer_name }}</span>
                            </span>
                            <a href="tel:{{ $order->customer_phone }}" class="inline-flex items-center gap-1.5 text-[12.5px] font-medium text-slate-700 hover:text-[#8A1450]">
                                <x-admin.icon name="phone" class="h-3.5 w-3.5 text-slate-500" />
                                <span>{{ $order->customer_phone }}</span>
                            </a>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-0.5 text-[11.5px] text-slate-600">
                            <span class="inline-flex items-center gap-1.5">
                                <x-admin.icon name="calendar" class="h-3.5 w-3.5 text-slate-500" />
                                <span>{{ $order->created_at->format('d M Y, h:i A') }} ({{ $order->created_at->diffForHumans() }})</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <x-admin.icon name="package" class="h-3.5 w-3.5 text-slate-500" />
                                <span>{{ $totalItemsQty }} {{ \Illuminate\Support\Str::plural('item', $totalItemsQty) }}</span>
                            </span>
                        </div>
                    </div>

                    {{-- Total Amount (Upper-Right) --}}
                    <div class="text-left sm:text-right">
                        <p class="text-[11px] font-medium text-slate-500">Total Amount</p>
                        <p class="text-[22px] font-extrabold leading-tight tracking-tight text-[#8A1450]">
                            {{ $currency }}{{ number_format((float) $order->total_amount, 2) }}
                        </p>
                    </div>
                </div>

                {{-- 3. CUSTOMER NOTE --}}
                @if($order->customer_note)
                    <div class="mt-2.5 flex items-center gap-2 rounded-[8px] border border-[#FDE68A] bg-[#FFFBEB] px-3 py-1 text-[11.5px] text-[#78350F]">
                        <x-admin.icon name="file-text" class="h-3.5 w-3.5 flex-shrink-0 text-[#B45309]" />
                        <span><strong class="font-bold">Customer note:</strong> {{ $order->customer_note }}</span>
                    </div>
                @endif

                {{-- 4 & 5. FOOD ITEMS (LEFT) + VERTICAL DIVIDER + ORDER SUMMARY (RIGHT) --}}
                <div class="mt-2.5 flex flex-col gap-3 lg:flex-row lg:items-stretch lg:gap-0">
                    {{-- Food Items Container --}}
                    <div class="flex-1 space-y-1.5 rounded-[12px] border border-slate-200/85 bg-white p-2">
                        @foreach($order->items as $item)
                            @php
                                $itemFoodType = $item->menuItem
                                    ? \App\Models\MenuItem::normalizeFoodType($item->menuItem->food_type)
                                    : ($item->combo ? ($item->combo->foodTypeSummary()['classification'] ?? null) : null);

                                $itemImageUrl = $item->menuItem?->imageUrl()
                                    ?? ($item->combo?->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->combo->image_path) : null);

                                $rowTheme = match ($itemFoodType) {
                                    'veg' => 'bg-[#E8FBEA] border-[#BBF7D0]',
                                    'non_veg' => 'bg-[#FFF0F2] border-[#FECDD3]',
                                    'egg' => 'bg-[#FFFBEB] border-[#FDE68A]',
                                    default => 'bg-slate-50 border-slate-200',
                                };
                                $badgeTheme = match ($itemFoodType) {
                                    'veg' => 'bg-[#DCFCE7] text-[#15803D] border-[#15803D]/20',
                                    'non_veg' => 'bg-[#FFE4E6] text-[#BE123C] border-[#BE123C]/20',
                                    'egg' => 'bg-[#FEF3C7] text-[#B45309] border-[#B45309]/20',
                                    default => 'bg-slate-100 text-slate-700 border-slate-300/70',
                                };
                                $badgeIcon = match ($itemFoodType) {
                                    'veg' => 'leaf',
                                    'non_veg' => 'drumstick',
                                    'egg' => 'egg',
                                    default => 'sparkles',
                                };
                                $badgeText = match ($itemFoodType) {
                                    'veg' => 'VEG',
                                    'non_veg' => 'NON-VEG',
                                    'egg' => 'EGG',
                                    'mixed' => 'MIXED',
                                    default => null,
                                };
                            @endphp
                            <div class="flex flex-col gap-2 rounded-[10px] border px-2.5 py-2 sm:flex-row sm:items-center sm:justify-between sm:gap-2.5 sm:py-1.5 {{ $rowTheme }}">
                                <div class="flex min-w-0 flex-1 items-center gap-3">
                                    {{-- Actual Menu Image (108x50 on desktop) or Placeholder --}}
                                    <div class="h-12 w-20 flex-shrink-0 overflow-hidden rounded-[8px] border border-black/5 bg-white sm:h-[50px] sm:w-[108px]">
                                        @if($itemImageUrl)
                                            <img src="{{ $itemImageUrl }}" alt="{{ $item->item_name }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-[#FFF5F8] text-[#8A1450]/35" title="No image available">
                                                <x-admin.icon name="coffee" class="h-5 w-5" />
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                            <p class="text-[13px] font-bold leading-snug text-[#1E293B] sm:truncate">{{ $item->item_name }}</p>
                                            @if($badgeText)
                                                <span class="inline-flex flex-shrink-0 items-center gap-1 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-[10.5px] font-bold tracking-wide {{ $badgeTheme }}">
                                                    <x-admin.icon :name="$badgeIcon" class="h-3 w-3 flex-shrink-0" />
                                                    <span>{{ $badgeText }}</span>
                                                </span>
                                            @endif
                                        </div>
                                        @if($item->variation_name)
                                            <p class="text-[11px] text-slate-600">{{ $item->variation_name }}</p>
                                        @endif
                                        @if($item->customizations)
                                            <p class="truncate text-[11px] text-slate-600">{{ collect($item->customizations)->flatten(1)->pluck('name')->join(', ') }}</p>
                                        @endif
                                        @if($item->combo_selections)
                                            <p class="truncate text-[11px] text-slate-600">
                                                {{ collect($item->combo_selections)->map(fn ($names, $g) => $g.': '.implode(', ', $names))->join(' · ') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-shrink-0 items-center justify-between gap-4 border-t border-black/5 pt-1.5 sm:ml-auto sm:justify-end sm:gap-8 sm:border-t-0 sm:pt-0">
                                    <span class="inline-flex h-6 min-w-[46px] items-center justify-center rounded-[6px] border border-slate-200/90 bg-white px-2 text-[11.5px] font-bold text-[#24212A]">
                                        × {{ $item->quantity }}
                                    </span>
                                    <span class="min-w-[68px] text-right text-[13px] font-extrabold text-[#8A1450]">
                                        {{ $currency }}{{ number_format((float) $item->line_total, 2) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Thin Vertical Divider --}}
                    <div class="hidden w-px bg-slate-200/90 lg:mx-3 lg:block"></div>

                    {{-- Order Summary (Right Side) --}}
                    <div class="lg:w-[300px] lg:flex-shrink-0">
                        <div class="flex h-full flex-col justify-start rounded-[12px] border border-slate-200/85 bg-white px-4 py-3">
                            <div class="flex items-center gap-2 text-[#8A1450]">
                                <x-admin.icon name="shopping-basket" class="h-4 w-4" />
                                <h3 class="text-[13px] font-bold">Order Summary</h3>
                            </div>

                            @if($hasDietarySummary)
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    @if($dietaryCounts['non_veg'] > 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#BE123C]/20 bg-[#FFE4E6] px-2.5 py-1 text-[11.5px] font-bold text-[#BE123C]">
                                            <x-admin.icon name="drumstick" class="h-3.5 w-3.5" />
                                            <span>Non-Veg: {{ $dietaryCounts['non_veg'] }}</span>
                                        </span>
                                    @endif
                                    @if($dietaryCounts['veg'] > 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#15803D]/20 bg-[#DCFCE7] px-2.5 py-1 text-[11.5px] font-bold text-[#15803D]">
                                            <x-admin.icon name="leaf" class="h-3.5 w-3.5" />
                                            <span>Veg: {{ $dietaryCounts['veg'] }}</span>
                                        </span>
                                    @endif
                                    @if($dietaryCounts['egg'] > 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#B45309]/20 bg-[#FEF3C7] px-2.5 py-1 text-[11.5px] font-bold text-[#B45309]">
                                            <x-admin.icon name="egg" class="h-3.5 w-3.5" />
                                            <span>Egg: {{ $dietaryCounts['egg'] }}</span>
                                        </span>
                                    @endif
                                    @if($dietaryCounts['mixed'] > 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-300/80 bg-slate-100 px-2.5 py-1 text-[11.5px] font-bold text-slate-700">
                                            <x-admin.icon name="sparkles" class="h-3.5 w-3.5" />
                                            <span>Mixed: {{ $dietaryCounts['mixed'] }}</span>
                                        </span>
                                    @endif
                                </div>
                            @else
                                <p class="mt-2 text-xs text-slate-500">{{ $totalItemsQty }} {{ \Illuminate\Support\Str::plural('item', $totalItemsQty) }} ordered</p>
                            @endif
                        </div>
                    </div>
                </div>

                <p x-cloak x-show="statusError" x-text="statusError" class="mt-2 text-xs font-semibold text-[#DC2626]"></p>

                {{-- 6. ACTION BUTTONS --}}
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <template x-for="nextStatus in nextStatuses.filter(s => s !== 'cancelled')" :key="nextStatus">
                            <button
                                type="button"
                                @click="changeStatus(nextStatus)"
                                :disabled="loadingStatus !== null"
                                class="inline-flex h-8 items-center justify-center gap-1.5 rounded-[8px] px-3.5 text-[12px] font-bold text-white shadow-sm transition disabled:opacity-60"
                                :class="nextStatus === 'accepted'
                                    ? 'bg-[#16A34A] hover:bg-[#15803D]'
                                    : 'bg-[#8A1450] hover:bg-[#A9165F]'"
                            >
                                <span x-show="loadingStatus !== nextStatus"><x-admin.icon name="check" class="h-3.5 w-3.5" /></span>
                                <span x-show="loadingStatus === nextStatus" x-cloak class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                                <span x-text="loadingStatus === nextStatus ? 'Updating...' : transitionLabel(nextStatus)"></span>
                            </button>
                        </template>

                        <template x-if="nextStatuses.includes('cancelled')">
                            <button
                                type="button"
                                @click="openCancelModal(@js(route('admin.orders.status', $order)), @js($orderRef), (data) => applyStatus(data))"
                                :disabled="loadingStatus !== null"
                                class="inline-flex h-8 items-center justify-center gap-1.5 rounded-[8px] border border-[#FCA5A5] bg-white px-3.5 text-[12px] font-bold text-[#DC2626] transition hover:bg-red-50 disabled:opacity-60"
                            >
                                <x-admin.icon name="x-circle" class="h-3.5 w-3.5" />
                                <span>Cancel Order</span>
                            </button>
                        </template>
                    </div>

                    <a
                        href="{{ route('admin.orders.show', $order) }}"
                        class="inline-flex h-8 items-center justify-center gap-1.5 rounded-[8px] border border-slate-300 bg-white px-3.5 text-[12px] font-bold text-[#1E293B] transition hover:border-slate-400 hover:bg-slate-50"
                    >
                        <x-admin.icon name="eye" class="h-3.5 w-3.5" />
                        <span>View Full Details</span>
                    </a>
                </div>
            </article>
        @empty
            <x-admin.empty-state
                icon="clipboard-list"
                title="No orders match your filter"
                description="Try selecting another status tab or clearing your search query."
            />
        @endforelse
    </div>

    @if($orders->hasPages())
        <div>{{ $orders->links() }}</div>
    @endif

    {{-- Cancellation Reason Confirmation Modal --}}
    <x-admin.modal name="cancelModalOpen" title="Cancel Order" maxWidth="max-w-md">
        <form @submit.prevent="submitCancelModal()" class="space-y-4">
            <p class="text-sm text-[#77717A]">
                Are you sure you want to cancel order <span class="font-bold text-[#24212A]" x-text="'#' + cancelOrderRef"></span>? This action will notify staff and record the reason.
            </p>
            <p x-cloak x-show="cancelError" x-text="cancelError" role="alert" class="text-sm font-semibold text-[#DC2626]"></p>
            <div>
                <label class="admin-label">Cancellation Reason (optional)</label>
                <textarea
                    x-model="cancelNote"
                    rows="3"
                    maxlength="500"
                    placeholder="e.g., Customer requested cancellation, item out of stock..."
                    class="admin-input"
                ></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="cancelModalOpen = false" class="admin-btn-secondary">Keep Order</button>
                <button
                    type="submit"
                    :disabled="cancelling"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#DC2626] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 disabled:opacity-60"
                >
                    <span x-text="cancelling ? 'Cancelling...' : 'Confirm Cancellation'"></span>
                </button>
            </div>
        </form>
    </x-admin.modal>
</div>
@endsection
