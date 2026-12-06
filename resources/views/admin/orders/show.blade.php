@extends('layouts.admin')

@section('heading', 'Order '.$order->public_ref)

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-[#85134B]">Orders</a>
    <span>/</span>
    <span class="text-[#85134B]">{{ $order->public_ref }}</span>
@endsection

@section('content')
@php
    $currency = config('kafe.currency', '₹');
    $user = auth()->user();
    $canRecordPayment = $user->hasAdminRole('owner', 'manager', 'cashier') && (float) $dueAmount > 0;
    $statusLabel = $order->status === 'submitted' ? 'New / Pending' : ucfirst($order->status);
    $actionLabels = [
        'accepted' => 'Accept Order',
        'preparing' => 'Start Preparing',
        'ready' => 'Mark Ready for Pickup',
        'completed' => 'Mark Completed',
    ];
@endphp

<div class="space-y-6">
    {{-- Top Order Summary Bar --}}
    <div class="admin-card flex flex-wrap items-center justify-between gap-4 p-5">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary py-2 text-xs">
                <x-admin.icon name="arrow-left" class="h-4 w-4" />
                <span>Back to Queue</span>
            </a>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-extrabold text-[#24212A]">{{ $order->public_ref }}</h2>
                    <x-admin.badge :variant="$order->status" dot>{{ $statusLabel }}</x-admin.badge>
                    <x-admin.badge :variant="$order->order_type">{{ str_replace('_', '-', ucfirst($order->order_type)) }}</x-admin.badge>
                    <x-admin.badge :variant="$order->payment_status">{{ ucfirst($order->payment_status) }}</x-admin.badge>
                </div>
                <p class="mt-0.5 text-xs text-[#77717A]">
                    Received {{ ($order->received_at ?? $order->created_at)->format('d M Y, h:i A') }} · Source: {{ ucfirst($order->source ?? 'website') }}
                </p>
            </div>
        </div>

        <button type="button" onclick="window.print()" class="admin-btn-secondary py-2 text-xs print:hidden">
            <span>Print Order Slip</span>
        </button>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left 2 Columns: Customer, Items & Breakdown, Status Timeline --}}
        <section class="space-y-6 lg:col-span-2">
            <x-admin.card title="Customer & Order Details" icon="users">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#77717A]">Customer</p>
                        <p class="mt-1 text-base font-bold text-[#24212A]">{{ $order->customer_name }}</p>
                        <p class="mt-0.5 text-sm text-[#77717A]">{{ $order->customer_phone }}</p>
                    </div>
                    <div class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#77717A]">Order Summary</p>
                        <p class="mt-1 text-sm font-semibold text-[#24212A]">
                            {{ str_replace('_', ' ', ucfirst($order->order_type)) }} · {{ $order->items->sum('quantity') }} items
                        </p>
                        @if($order->accepted_at)
                            <p class="mt-0.5 text-xs text-[#77717A]">Accepted {{ $order->accepted_at->format('d M Y, h:i A') }}</p>
                        @endif
                    </div>
                </div>

                @if($order->customer_note)
                    <div class="mt-4 rounded-xl border border-amber-200/80 bg-amber-50/70 p-4 text-sm text-amber-900">
                        <p class="text-xs font-bold uppercase tracking-wider">Customer Note</p>
                        <p class="mt-1">{{ $order->customer_note }}</p>
                    </div>
                @endif

                @if($order->cancellation_reason)
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-[#DC3545]">
                        <p class="text-xs font-bold uppercase tracking-wider">Cancellation Reason</p>
                        <p class="mt-1">{{ $order->cancellation_reason }}</p>
                    </div>
                @endif

                {{-- Item Breakdown --}}
                <div class="mt-6 overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm">
                        <thead class="admin-table-head">
                            <tr>
                                <th class="px-3 py-2.5">Item &amp; Customizations</th>
                                <th class="px-3 py-2.5 text-center">Qty</th>
                                <th class="px-3 py-2.5 text-right">Unit</th>
                                <th class="px-3 py-2.5 text-right">Line Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1E3EA]">
                            @foreach($order->items as $item)
                                @php
                                    $itemFoodType = $item->menuItem?->food_type ?? ($item->combo ? ($item->combo->foodTypeSummary()['classification'] ?? null) : null);
                                @endphp
                                <tr>
                                    <td class="px-3 py-3.5 align-top">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-bold text-[#24212A]">{{ $item->item_name }}</p>
                                            @if($itemFoodType)
                                                <x-food-type-badge :type="$itemFoodType" size="xs" />
                                            @endif
                                        </div>
                                        @if($item->variation_name)
                                            <p class="mt-0.5 text-xs text-[#77717A]">Variation: {{ $item->variation_name }}</p>
                                        @endif
                                        @if($item->customizations)
                                            <p class="mt-0.5 text-xs text-[#85134B]">
                                                Add-ons: {{ collect($item->customizations)->flatten(1)->pluck('name')->join(', ') }}
                                            </p>
                                        @endif
                                        @if($item->combo_selections)
                                            <div class="mt-1 space-y-0.5 text-xs text-[#77717A]">
                                                @foreach($item->combo_selections as $groupName => $names)
                                                    <p><span class="font-semibold text-[#24212A]">{{ $groupName }}:</span> {{ implode(', ', $names) }}</p>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5 text-center align-top font-semibold">{{ $item->quantity }}</td>
                                    <td class="px-3 py-3.5 text-right align-top text-[#77717A]">{{ $currency }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="px-3 py-3.5 text-right align-top font-bold text-[#24212A]">{{ $currency }}{{ number_format((float) $item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pricing Summary --}}
                <div class="mt-4 space-y-2 border-t border-[#F1E3EA] pt-4 text-sm">
                    @if((float) $order->discount_amount > 0)
                        <div class="flex justify-between text-[#198754]">
                            <span>Discount applied</span>
                            <span class="font-semibold">-{{ $currency }}{{ number_format((float) $order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-extrabold text-[#24212A]">
                        <span>Order Total</span>
                        <span class="text-[#85134B]">{{ $currency }}{{ number_format((float) $order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-[#77717A]">
                        <span>Paid offline</span>
                        <span>{{ $currency }}{{ number_format((float) $paidAmount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-xs font-bold {{ (float) $dueAmount > 0 ? 'text-[#E9A23B]' : 'text-[#198754]' }}">
                        <span>Balance due</span>
                        <span>{{ $currency }}{{ number_format((float) $dueAmount, 2) }}</span>
                    </div>
                </div>
            </x-admin.card>

            {{-- Status Timeline --}}
            <x-admin.card title="Order Timeline" icon="clock">
                @if($order->statusHistory->isEmpty())
                    <p class="text-sm text-[#77717A]">Order submitted by customer. No status updates recorded yet.</p>
                @else
                    <ol class="relative ml-2 space-y-5 border-l-2 border-[#F1E3EA] pl-5">
                        @foreach($order->statusHistory as $history)
                            <li class="relative">
                                <span class="absolute -left-[27px] top-1 flex h-3 w-3 rounded-full border-2 border-white bg-[#E83287] ring-2 ring-[#FFF0F6]"></span>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-admin.badge :variant="$history->new_status">{{ str_replace('_', ' ', ucfirst($history->new_status)) }}</x-admin.badge>
                                    <span class="text-xs text-[#77717A]">
                                        {{ $history->created_at->format('d M Y, h:i A') }}
                                        @if($history->user) · by {{ $history->user->name }} @endif
                                    </span>
                                </div>
                                @if($history->note)
                                    <p class="mt-1.5 rounded-xl bg-[#FFF5F8] px-3 py-2 text-xs text-[#24212A]">{{ $history->note }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-admin.card>
        </section>

        {{-- Right Sidebar: Status Transitions + Payments --}}
        <aside class="space-y-6 print:hidden">
            @if($order->next_statuses !== [])
                <x-admin.card title="Update Order Status" icon="refresh-cw">
                    {{-- Quick 1-click transition buttons --}}
                    @php
                        $nonCancel = array_values(array_filter($order->next_statuses, fn ($s) => $s !== 'cancelled'));
                    @endphp
                    @if($nonCancel !== [])
                        <div class="mb-4 flex flex-col gap-2">
                            @foreach($nonCancel as $nextStatus)
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                                    <button type="submit" class="admin-btn-accent w-full">
                                        <x-admin.icon name="check" class="h-4 w-4" />
                                        <span>{{ $actionLabels[$nextStatus] ?? ucfirst($nextStatus) }}</span>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    {{-- Detailed Status / Cancellation Form --}}
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-3 border-t border-[#F1E3EA] pt-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="admin-label">Status with Note / Reason</label>
                            <select id="status" name="status" required class="admin-select">
                                @foreach($order->next_statuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="note" class="admin-label">Note / Cancellation Reason</label>
                            <textarea id="note" name="note" maxlength="500" rows="3" placeholder="Optional note for timeline or cancellation reason..." class="admin-input"></textarea>
                        </div>
                        <button type="submit" class="admin-btn-primary w-full">Save Status Update</button>
                    </form>
                </x-admin.card>
            @endif

            <x-admin.card title="Offline Payments" icon="banknote">
                @if($order->payments->isEmpty())
                    <p class="text-xs text-[#77717A]">No offline payment recorded for this order yet.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach($order->payments as $payment)
                            <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 px-3.5 py-2.5 text-xs">
                                <div>
                                    <p class="font-bold uppercase text-[#24212A]">{{ $payment->method }}</p>
                                    <p class="text-[#77717A]">{{ $payment->paid_at->format('d M Y, h:i A') }}</p>
                                </div>
                                <span class="text-sm font-bold text-[#198754]">{{ $currency }}{{ number_format((float) $payment->amount, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($canRecordPayment)
                    <form method="POST" action="{{ route('admin.orders.payments.store', $order) }}" class="mt-4 space-y-3 border-t border-[#F1E3EA] pt-4">
                        @csrf
                        <p class="text-xs font-bold text-[#24212A]">Record Counter Payment</p>
                        <div>
                            <label class="admin-label">Amount ({{ $currency }})</label>
                            <input name="amount" type="number" min="0.01" max="{{ $dueAmount }}" step="0.01" value="{{ $dueAmount }}" required class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label">Payment Method</label>
                            <select name="method" required class="admin-select">
                                @foreach(['cash', 'upi', 'card', 'other'] as $method)
                                    <option value="{{ $method }}">{{ strtoupper($method) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="admin-label">Reference (optional)</label>
                            <input name="reference" type="text" maxlength="120" placeholder="UPI ref / Receipt #" class="admin-input">
                        </div>
                        <button type="submit" class="admin-btn-primary w-full">Record Payment</button>
                    </form>
                @endif
            </x-admin.card>
        </aside>
    </div>
</div>
@endsection
