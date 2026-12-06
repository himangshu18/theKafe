{{-- Persistent Incoming Order Alert Popup (Redesigned to Match Reference) --}}
<div
    x-cloak
    x-show="unacknowledgedOrders.length > 0 && !alertMinimized"
    x-transition.opacity.duration.200ms
    class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#24212A]/60 p-4 backdrop-blur-[2px]"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="order-alert-heading"
>
    <template x-if="activeAlert">
        <div
            @click.stop
            class="w-full max-w-2xl overflow-hidden rounded-3xl border border-[#85134B]/20 bg-white shadow-2xl"
        >
            {{-- 1. Burgundy / Pink Gradient Header --}}
            <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-[#85134B] via-[#A9165F] to-[#E83287] px-5 py-4 text-white sm:px-6">
                <div class="flex items-center gap-3.5">
                    <span class="relative flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-2xl bg-white/30"></span>
                        <x-admin.icon name="bell" class="relative h-5 w-5 text-white" />
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 id="order-alert-heading" class="text-lg font-extrabold tracking-tight">New Incoming Order</h2>
                            <span
                                class="rounded-full bg-white px-2.5 py-0.5 text-xs font-extrabold text-[#85134B] shadow-sm"
                                x-text="`${alertIndex + 1} of ${unacknowledgedOrders.length}`"
                            ></span>
                        </div>
                        <p class="mt-0.5 text-xs text-white/90">Requires acknowledgement — sound repeats until acknowledged</p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="alertMinimized = true"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-white/25 bg-white/15 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/25"
                    title="Collapse popup without acknowledging (sound continues)"
                >
                    <span aria-hidden="true">—</span>
                    <span>Minimize</span>
                </button>
            </div>

            {{-- Multiple Pending Orders Navigation Strip --}}
            <div x-show="unacknowledgedOrders.length > 1" class="flex items-center justify-between gap-2 border-b border-[#F1E3EA] bg-[#FFF5F8] px-5 py-2.5 sm:px-6">
                <span class="text-xs font-bold text-[#85134B]" x-text="`${unacknowledgedOrders.length} orders awaiting acknowledgement`"></span>
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="prevAlert()"
                        :disabled="alertIndex <= 0"
                        class="rounded-lg border border-[#F1E3EA] bg-white px-2.5 py-1 text-xs font-semibold text-[#24212A] transition hover:border-[#F6A9CA] disabled:opacity-40"
                    >
                        ← Prev
                    </button>
                    <button
                        type="button"
                        @click="nextAlert()"
                        :disabled="alertIndex >= unacknowledgedOrders.length - 1"
                        class="rounded-lg border border-[#F1E3EA] bg-white px-2.5 py-1 text-xs font-semibold text-[#24212A] transition hover:border-[#F6A9CA] disabled:opacity-40"
                    >
                        Next →
                    </button>
                </div>
            </div>

            <div class="space-y-4 p-5 sm:p-6">
                {{-- 2. Order Information Card --}}
                <div class="grid items-center gap-4 rounded-2xl border border-[#F1E3EA] bg-white p-4 shadow-[0_2px_10px_rgba(133,19,75,0.04)] sm:grid-cols-[1fr_auto]">
                    <div class="space-y-2.5">
                        {{-- Badges Row: Order ID + Copy, Order Type, Order Status, Payment Status --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                @click="copyOrderRef(activeAlert.public_ref)"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-[#85134B] px-3 py-1.5 text-xs font-bold tracking-wide text-white transition hover:bg-[#A9165F]"
                                title="Copy Order ID"
                            >
                                <span x-text="activeAlert.public_ref"></span>
                                <x-admin.icon name="copy" class="h-3.5 w-3.5 text-[#F6A9CA]" />
                            </button>
                            <span
                                x-cloak
                                x-show="copiedOrderRef === activeAlert.public_ref"
                                class="rounded-full bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-bold text-[#15803D]"
                            >
                                Copied!
                            </span>

                            <span class="inline-flex items-center gap-1.5 rounded-full border border-purple-200/80 bg-purple-50 px-3 py-1 text-xs font-semibold capitalize text-purple-700">
                                <x-admin.icon name="shopping-bag" class="h-3.5 w-3.5" />
                                <span x-text="(activeAlert.order_type || 'pickup').replace('_', '-')"></span>
                            </span>

                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200/80 bg-amber-50 px-3 py-1 text-xs font-semibold capitalize text-amber-800">
                                <x-admin.icon name="clock" class="h-3.5 w-3.5" />
                                <span x-text="activeAlert.status === 'submitted' ? 'Pending' : activeAlert.status"></span>
                            </span>

                            <span
                                class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold capitalize"
                                :class="activeAlert.payment_status === 'paid'
                                    ? 'border-[#15803D]/25 bg-[#DCFCE7] text-[#15803D]'
                                    : (activeAlert.payment_status === 'partial'
                                        ? 'border-[#B45309]/25 bg-[#FEF3C7] text-[#B45309]'
                                        : 'border-slate-200 bg-slate-100 text-slate-700')"
                                x-text="activeAlert.payment_status || 'unpaid'"
                            ></span>
                        </div>

                        {{-- Customer Name & Clickable Mobile --}}
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-sm">
                            <span class="inline-flex items-center gap-1.5 font-bold text-[#24212A]">
                                <x-admin.icon name="user" class="h-4 w-4 text-[#77717A]" />
                                <span x-text="activeAlert.customer_name"></span>
                            </span>
                            <a
                                x-show="activeAlert.customer_phone"
                                :href="`tel:${activeAlert.customer_phone}`"
                                class="inline-flex items-center gap-1.5 font-semibold text-[#85134B] transition hover:text-[#E83287] hover:underline"
                            >
                                <x-admin.icon name="phone" class="h-4 w-4" />
                                <span x-text="activeAlert.customer_phone"></span>
                            </a>
                        </div>

                        {{-- Date/Time & Elapsed Time --}}
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-[#77717A]">
                            <span class="inline-flex items-center gap-1.5">
                                <x-admin.icon name="calendar" class="h-3.5 w-3.5" />
                                <span x-text="activeAlert.order_time"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-admin.icon name="hourglass" class="h-3.5 w-3.5" />
                                <span x-text="activeAlert.human_time"></span>
                            </span>
                        </div>
                    </div>

                    {{-- Total Amount --}}
                    <div class="border-t border-[#F1E3EA] pt-3 sm:border-l sm:border-t-0 sm:pl-6 sm:pt-0 sm:text-right">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#77717A]">Total Amount</p>
                        <p class="mt-0.5 text-2xl font-extrabold tracking-tight text-[#85134B] sm:text-3xl">
                            {{ config('kafe.currency', '₹') }}<span x-text="Number(activeAlert.total_amount || 0).toFixed(2)"></span>
                        </p>
                    </div>
                </div>

                {{-- 3 & 4. Food Items + Order Summary Header --}}
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#24212A]">
                            Ordered Items (<span x-text="activeAlert.items_count || activeAlert.items.length"></span>)
                        </h3>

                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                            <span class="inline-flex items-center gap-1 font-semibold text-[#77717A]">
                                <x-admin.icon name="shopping-bag" class="h-3.5 w-3.5 text-[#85134B]" />
                                <span>Order Summary:</span>
                            </span>
                            <span
                                class="rounded-full border border-[#F6A9CA]/70 bg-[#FFF0F6] px-2.5 py-0.5 text-[11px] font-bold text-[#85134B]"
                                x-text="`${activeAlert.items_count || activeAlert.items.length} ${(activeAlert.items_count || activeAlert.items.length) === 1 ? 'Item' : 'Items'}`"
                            ></span>

                            {{-- Only display food types actually present (> 0) --}}
                            <template x-if="(activeAlert.food_type_counts?.veg ?? 0) > 0">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full border border-[#15803D]/20 bg-[#DCFCE7] px-2.5 py-0.5 text-[11px] font-bold text-[#15803D]"
                                    x-text="`${activeAlert.food_type_counts.veg} VEG`"
                                ></span>
                            </template>
                            <template x-if="(activeAlert.food_type_counts?.non_veg ?? 0) > 0">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full border border-[#B91C1C]/20 bg-[#FEE2E2] px-2.5 py-0.5 text-[11px] font-bold text-[#B91C1C]"
                                    x-text="`${activeAlert.food_type_counts.non_veg} NON-VEG`"
                                ></span>
                            </template>
                            <template x-if="(activeAlert.food_type_counts?.egg ?? 0) > 0">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full border border-[#B45309]/20 bg-[#FEF3C7] px-2.5 py-0.5 text-[11px] font-bold text-[#B45309]"
                                    x-text="`${activeAlert.food_type_counts.egg} EGG`"
                                ></span>
                            </template>
                            <template x-if="(activeAlert.food_type_counts?.mixed ?? 0) > 0">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full border border-slate-300/80 bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-700"
                                    x-text="`${activeAlert.food_type_counts.mixed} MIXED`"
                                ></span>
                            </template>
                        </div>
                    </div>

                    {{-- Ordered Items List with Actual Menu Photos & Subtle Food-Type Row Tints --}}
                    <div class="max-h-64 space-y-2.5 overflow-y-auto pr-1">
                        <template x-for="(item, idx) in activeAlert.items" :key="idx">
                            <div
                                class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border p-2.5 sm:flex-nowrap sm:p-3"
                                :class="item.food_type === 'non_veg'
                                    ? 'border-[#FECACA]/70 bg-[#FEF2F2]'
                                    : (item.food_type === 'egg'
                                        ? 'border-[#FDE68A]/70 bg-[#FFFBEB]'
                                        : (item.food_type === 'mixed'
                                            ? 'border-slate-200 bg-slate-50'
                                            : 'border-[#BBF7D0]/70 bg-[#F0FDF4]'))"
                            >
                                <div class="flex min-w-0 flex-1 items-center gap-3.5">
                                    {{-- Prominent Menu Photo (104-116px wide, 16:10 ratio) --}}
                                    <div class="aspect-[16/10] w-[104px] flex-shrink-0 overflow-hidden rounded-xl border border-black/5 bg-white shadow-sm sm:w-[116px]">
                                        <template x-if="item.image_url">
                                            <img :src="item.image_url" :alt="item.name" class="h-full w-full object-cover">
                                        </template>
                                        <template x-if="!item.image_url">
                                            <div class="flex h-full w-full items-center justify-center bg-[#FFF5F8] text-[#85134B]/35">
                                                <x-admin.icon name="coffee" class="h-7 w-7" />
                                            </div>
                                        </template>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-[#24212A]" x-text="item.name"></p>
                                        <p x-show="item.variation" class="text-xs font-medium text-[#85134B]" x-text="item.variation"></p>
                                        <p x-show="item.description" class="mt-0.5 line-clamp-2 text-xs text-[#77717A]" x-text="item.description"></p>
                                    </div>
                                </div>

                                <div class="ml-auto flex flex-shrink-0 items-center gap-2.5 sm:gap-3">
                                    {{-- Reusable Food-Type Badge --}}
                                    <x-food-type-badge type="veg" size="xs" x-show="!item.food_type || item.food_type === 'veg'" />
                                    <x-food-type-badge type="non_veg" size="xs" x-show="item.food_type === 'non_veg'" />
                                    <x-food-type-badge type="egg" size="xs" x-show="item.food_type === 'egg'" />
                                    <x-food-type-badge type="mixed" size="xs" x-show="item.food_type === 'mixed'" />

                                    {{-- Quantity Box --}}
                                    <span
                                        class="inline-flex min-w-[44px] items-center justify-center rounded-xl border border-black/10 bg-white px-2.5 py-1 text-xs font-extrabold text-[#24212A]"
                                        x-text="`× ${item.quantity}`"
                                    ></span>

                                    {{-- Item Subtotal --}}
                                    <span class="min-w-[72px] border-l border-black/10 pl-3 text-right text-sm font-extrabold text-[#24212A]">
                                        {{ config('kafe.currency', '₹') }}<span x-text="Number(item.line_total || 0).toFixed(2)"></span>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Sound Activation Prompt Inside Popup If Browser Blocked Audio --}}
                <div
                    x-show="soundEnabled && soundNeedsActivation"
                    class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-300 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900"
                >
                    <span class="font-semibold">Browser blocked audio autoplay. Click to activate sound alerts.</span>
                    <button type="button" @click="activateSound()" class="rounded-lg bg-amber-600 px-3 py-1 font-bold text-white hover:bg-amber-700">
                        Enable Notification Sound
                    </button>
                </div>

                {{-- 5. Action Buttons --}}
                <div class="grid gap-3 pt-1 sm:grid-cols-2">
                    <a
                        :href="activeAlert.url"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-[#24212A] shadow-sm transition hover:border-slate-400 hover:bg-slate-50"
                    >
                        <x-admin.icon name="eye" class="h-4 w-4" />
                        <span>View Order</span>
                    </a>
                    <button
                        type="button"
                        @click="acknowledgeOrder(activeAlert.notification_id)"
                        :disabled="isAcknowledging(activeAlert.notification_id)"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#16A34A] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#15803D] focus:outline-none focus:ring-2 focus:ring-[#16A34A]/40 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <x-admin.icon name="check" class="h-4 w-4" />
                        <span x-text="isAcknowledging(activeAlert.notification_id) ? 'Acknowledging...' : 'Acknowledge Order'"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

{{-- Minimized Persistent Floating Pill --}}
<div
    x-cloak
    x-show="unacknowledgedOrders.length > 0 && alertMinimized"
    class="fixed bottom-4 left-4 z-40 lg:left-[17rem]"
>
    <button
        type="button"
        @click="alertMinimized = false"
        class="flex items-center gap-2.5 rounded-full border-2 border-white bg-gradient-to-r from-[#85134B] to-[#E83287] px-4 py-2.5 text-xs font-bold text-white shadow-xl transition hover:scale-[1.02]"
    >
        <span class="relative flex h-2.5 w-2.5">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-80"></span>
            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
        </span>
        <span x-text="`${unacknowledgedOrders.length} Unacknowledged Order${unacknowledgedOrders.length > 1 ? 's' : ''} — Open Alert`"></span>
    </button>
</div>
