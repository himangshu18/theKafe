@extends('layouts.admin')

@section('heading', 'Accounting & Finance')

@section('content')
@php
    $currency = config('kafe.currency', '₹');
    $sections = [
        'overview' => 'Sales Overview',
        'expenses' => 'Expenses',
        'cash' => 'Cash Management',
        'transactions' => 'Transactions',
        'reports' => 'Financial Reports',
    ];
@endphp

<div x-data="{ section: @js($activeSection) }" class="space-y-6">
    {{-- Section Pills + Date Filter Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @foreach($sections as $key => $label)
                <button
                    type="button"
                    @click="section = '{{ $key }}'"
                    class="rounded-full border px-4 py-1.5 text-xs font-semibold transition"
                    :class="section === '{{ $key }}' ? 'border-[#E83287] bg-[#85134B] text-white' : 'border-[#F1E3EA] bg-white text-[#77717A] hover:border-[#F6A9CA] hover:text-[#24212A]'"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <a href="{{ route('admin.accounting.export', ['from' => $from, 'to' => $to]) }}" class="admin-btn-secondary py-2 text-xs">
            <x-admin.icon name="download" class="h-4 w-4 text-[#85134B]" />
            <span>Export CSV Report</span>
        </a>
    </div>

    {{-- Date Filter Card --}}
    <x-admin.card padding="p-4">
        <form method="GET" action="{{ route('admin.accounting.index') }}" class="flex flex-wrap items-end gap-3">
            <input type="hidden" name="section" :value="section">
            <div>
                <label for="from" class="admin-label">From Date</label>
                <input id="from" type="date" name="from" value="{{ $from }}" class="admin-input">
            </div>
            <div>
                <label for="to" class="admin-label">To Date</label>
                <input id="to" type="date" name="to" value="{{ $to }}" class="admin-input">
            </div>
            <button type="submit" class="admin-btn-primary">Apply Date Range</button>

            <div class="ml-auto flex flex-wrap items-center gap-1.5">
                <a href="{{ route('admin.accounting.index', ['from' => now()->toDateString(), 'to' => now()->toDateString(), 'section' => $activeSection]) }}" class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8] px-3 py-2 text-xs font-semibold text-[#85134B] hover:border-[#F6A9CA]">Today</a>
                <a href="{{ route('admin.accounting.index', ['from' => now()->startOfWeek()->toDateString(), 'to' => now()->toDateString(), 'section' => $activeSection]) }}" class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8] px-3 py-2 text-xs font-semibold text-[#85134B] hover:border-[#F6A9CA]">This Week</a>
                <a href="{{ route('admin.accounting.index', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString(), 'section' => $activeSection]) }}" class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8] px-3 py-2 text-xs font-semibold text-[#85134B] hover:border-[#F6A9CA]">This Month</a>
            </div>
        </form>
    </x-admin.card>

    {{-- KPI Summary Cards (Always Visible) --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card
            tone="emerald"
            icon="indian-rupee"
            watermark="coins"
            label="Collected Sales (Period)"
            :value="$currency . number_format((float) $salesTotal, 2)"
            :subtext="'Today: ' . $currency . number_format((float) $todaySalesTotal, 2)"
        />
        <x-admin.stat-card
            tone="pink"
            icon="banknote"
            watermark="banknote"
            label="Cash Sales (Period)"
            :value="$currency . number_format((float) $cashSalesTotal, 2)"
            :subtext="'This month total: ' . $currency . number_format((float) $monthSalesTotal, 2)"
        />
        <x-admin.stat-card
            tone="amber"
            icon="receipt"
            watermark="receipt"
            label="Total Expenses (Period)"
            :value="$currency . number_format((float) $expenseTotal, 2)"
            subtext="Cash &amp; digital payouts"
        />
        <x-admin.stat-card
            tone="violet"
            icon="trending-up"
            watermark="trending-up"
            label="Net Recorded"
            :value="$currency . number_format((float) $netTotal, 2)"
            subtext="Collected sales minus expenses"
        />
    </section>

    {{-- SECTION 1: SALES OVERVIEW --}}
    <div x-show="section === 'overview'" class="space-y-6">
        <div class="grid gap-6 lg:grid-cols-2">
            <x-admin.card title="Payment Method Breakdown" icon="banknote">
                <div class="space-y-3">
                    @foreach([
                        'cash' => ['label' => 'Cash Payments', 'badge' => 'success'],
                        'upi' => ['label' => 'UPI / QR', 'badge' => 'pink'],
                        'card' => ['label' => 'Card Swipe', 'badge' => 'info'],
                        'other' => ['label' => 'Other Methods', 'badge' => 'neutral'],
                    ] as $methodKey => $meta)
                        <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <x-admin.badge :variant="$meta['badge']">{{ strtoupper($methodKey) }}</x-admin.badge>
                                <span class="text-sm font-semibold text-[#24212A]">{{ $meta['label'] }}</span>
                            </div>
                            <span class="text-sm font-bold text-[#24212A]">{{ $currency }}{{ number_format((float) ($paymentMethodTotals[$methodKey] ?? 0), 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </x-admin.card>

            <x-admin.card title="Order Volume by Channel" subtitle="Order submissions vs counter orders (excluded from double-counting)" icon="store">
                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 px-4 py-3.5">
                        <div>
                            <p class="text-sm font-bold text-[#24212A]">Website Orders (Pay at Counter / Pickup)</p>
                            <p class="text-xs text-[#77717A]">{{ $websiteOrdersCount }} non-cancelled orders in period</p>
                        </div>
                        <span class="text-base font-extrabold text-[#85134B]">{{ $currency }}{{ number_format((float) $websiteOrdersTotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 px-4 py-3.5">
                        <div>
                            <p class="text-sm font-bold text-[#24212A]">Offline / Counter Orders</p>
                            <p class="text-xs text-[#77717A]">{{ $offlineOrdersCount }} non-cancelled orders in period</p>
                        </div>
                        <span class="text-base font-extrabold text-[#24212A]">{{ $currency }}{{ number_format((float) $offlineOrdersTotal, 2) }}</span>
                    </div>
                    <p class="rounded-xl bg-[#FFF0F6] px-3.5 py-2.5 text-xs text-[#85134B]">
                        Note: Revenue totals above use actual recorded offline payments (`OrderPayment`) so unpaid website orders are never counted twice.
                    </p>
                </div>
            </x-admin.card>
        </div>
    </div>

    {{-- SECTION 2: EXPENSES --}}
    <div x-show="section === 'expenses' || section === 'overview'" class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <x-admin.card title="Record an Expense" icon="receipt">
                <form method="POST" action="{{ route('admin.accounting.expenses.store') }}" class="grid gap-3.5 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label class="admin-label">Expense Date</label>
                        <input name="expense_date" type="date" value="{{ now()->toDateString() }}" required class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Amount ({{ $currency }})</label>
                        <input name="amount" type="number" min="0.01" step="0.01" required placeholder="0.00" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Category</label>
                        <select name="expense_category_id" class="admin-select">
                            <option value="">No category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Payment Method</label>
                        <select name="payment_method" required class="admin-select">
                            @foreach(['cash', 'upi', 'card', 'other'] as $method)
                                <option value="{{ $method }}">{{ strtoupper($method) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Vendor</label>
                        <input name="vendor" maxlength="120" placeholder="e.g., Dairy supplier" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Reference</label>
                        <input name="reference" maxlength="120" placeholder="Bill / Invoice #" class="admin-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label">Notes</label>
                        <textarea name="notes" rows="2" maxlength="1000" placeholder="Optional details..." class="admin-input"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="admin-btn-primary w-full">Save Expense</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.accounting.categories.store') }}" class="mt-4 flex gap-2 border-t border-[#F1E3EA] pt-4">
                    @csrf
                    <input name="name" required maxlength="120" placeholder="New expense category name..." class="admin-input flex-1">
                    <button type="submit" class="admin-btn-secondary whitespace-nowrap text-xs">Add Category</button>
                </form>
            </x-admin.card>
        </div>

        <div class="lg:col-span-7">
            <x-admin.card title="Expenses in Period" icon="list" padding="p-0">
                @if($expenses->isEmpty())
                    <div class="p-6">
                        <x-admin.empty-state icon="receipt" title="No expenses recorded" description="Expenses logged during the selected date range will appear here." />
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[520px] text-left text-sm">
                            <thead class="admin-table-head">
                                <tr>
                                    <th class="px-5 py-3">Date</th>
                                    <th class="px-3 py-3">Category / Vendor</th>
                                    <th class="px-3 py-3">Method</th>
                                    <th class="px-5 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F1E3EA]">
                                @foreach($expenses as $expense)
                                    <tr class="hover:bg-[#FFF5F8]/50">
                                        <td class="px-5 py-3 text-xs text-[#77717A]">{{ $expense->expense_date->format('d M Y') }}</td>
                                        <td class="px-3 py-3">
                                            <p class="font-semibold text-[#24212A]">{{ $expense->category?->name ?? $expense->vendor ?? 'Expense' }}</p>
                                            @if($expense->vendor && $expense->category)
                                                <p class="text-xs text-[#77717A]">{{ $expense->vendor }}</p>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3"><x-admin.badge>{{ strtoupper($expense->payment_method) }}</x-admin.badge></td>
                                        <td class="px-5 py-3 text-right font-bold text-[#DC3545]">-{{ $currency }}{{ number_format((float) $expense->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>

    {{-- SECTION 3: CASH MANAGEMENT --}}
    <div x-show="section === 'cash' || section === 'overview'" class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <x-admin.card title="Cash Register Session" icon="wallet">
                @if($cashSession)
                    <div class="space-y-4">
                        <div class="rounded-2xl border border-[#198754]/25 bg-[#EEFBF3] p-4">
                            <div class="flex items-center justify-between">
                                <x-admin.badge variant="active" dot>Register Open</x-admin.badge>
                                <span class="text-xs text-[#77717A]">Opened {{ $cashSession->opened_at->format('d M, h:i A') }}</span>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <p class="text-[#77717A]">Opening Cash</p>
                                    <p class="text-sm font-bold text-[#24212A]">{{ $currency }}{{ number_format((float) $cashSession->opening_cash, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-[#77717A]">Expected in Drawer</p>
                                    <p class="text-sm font-extrabold text-[#198754]">{{ $currency }}{{ number_format((float) $cashSessionExpected, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-[#77717A]">Cash Inflow (+)</p>
                                    <p class="font-semibold text-[#198754]">+{{ $currency }}{{ number_format((float) $cashSessionIn, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-[#77717A]">Cash Outflow (-)</p>
                                    <p class="font-semibold text-[#DC3545]">-{{ $currency }}{{ number_format((float) $cashSessionOut, 2) }}</p>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.accounting.cash-sessions.close', $cashSession) }}" class="space-y-3 border-t border-[#F1E3EA] pt-4">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label class="admin-label">Counted Closing Cash ({{ $currency }})</label>
                                <input name="actual_closing_cash" type="number" min="0" step="0.01" required placeholder="0.00" class="admin-input">
                            </div>
                            <div>
                                <label class="admin-label">Closing Notes (optional)</label>
                                <textarea name="closing_notes" rows="2" placeholder="Any drawer discrepancy or handover note..." class="admin-input"></textarea>
                            </div>
                            <button type="submit" class="admin-btn-primary w-full">Close Cash Session</button>
                        </form>
                    </div>
                @else
                    <div class="space-y-4">
                        <p class="text-sm text-[#77717A]">No cash register session is currently open. Cash payments and expenses work anytime — open a session only if you want to track drawer float and closing reconciliation.</p>
                        <form method="POST" action="{{ route('admin.accounting.cash-sessions.store') }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="admin-label">Opening Float Cash ({{ $currency }})</label>
                                <input name="opening_cash" type="number" min="0" step="0.01" required placeholder="e.g., 1000.00" class="admin-input">
                            </div>
                            <button type="submit" class="admin-btn-accent w-full">Open Cash Session</button>
                        </form>
                    </div>
                @endif
            </x-admin.card>
        </div>

        <div class="lg:col-span-7 space-y-6">
            @if($cashSession)
                <x-admin.card title="Active Session Cash Movements" icon="arrow-left-right" padding="p-0">
                    @if($cashSession->transactions->isEmpty())
                        <div class="p-6 text-center text-xs text-[#77717A]">No cash inflows or outflows in this session yet.</div>
                    @else
                        <div class="divide-y divide-[#F1E3EA]">
                            @foreach($cashSession->transactions as $tx)
                                <div class="flex items-center justify-between px-5 py-3 text-sm">
                                    <div>
                                        <p class="font-semibold text-[#24212A]">{{ $tx->description }}</p>
                                        <p class="text-xs text-[#77717A]">{{ $tx->created_at->format('d M Y, h:i A') }}</p>
                                    </div>
                                    <span class="font-bold {{ $tx->type === 'in' ? 'text-[#198754]' : 'text-[#DC3545]' }}">
                                        {{ $tx->type === 'in' ? '+' : '-' }}{{ $currency }}{{ number_format((float) $tx->amount, 2) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-admin.card>
            @endif

            <x-admin.card title="Recent Closed Sessions" icon="clock" padding="p-0">
                @if($closedCashSessions->isEmpty())
                    <div class="p-6 text-center text-xs text-[#77717A]">No closed cash sessions recorded yet.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[520px] text-left text-xs">
                            <thead class="admin-table-head">
                                <tr>
                                    <th class="px-5 py-3">Closed At</th>
                                    <th class="px-3 py-3">Opening</th>
                                    <th class="px-3 py-3">Expected</th>
                                    <th class="px-5 py-3 text-right">Counted</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F1E3EA]">
                                @foreach($closedCashSessions as $closed)
                                    <tr>
                                        <td class="px-5 py-3 text-[#77717A]">{{ $closed->closed_at->format('d M Y, h:i A') }}</td>
                                        <td class="px-3 py-3 font-medium">{{ $currency }}{{ number_format((float) $closed->opening_cash, 2) }}</td>
                                        <td class="px-3 py-3 font-medium">{{ $currency }}{{ number_format((float) $closed->expected_closing_cash, 2) }}</td>
                                        <td class="px-5 py-3 text-right font-bold text-[#24212A]">{{ $currency }}{{ number_format((float) $closed->actual_closing_cash, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>

    {{-- SECTION 4: TRANSACTIONS & UNPAID ORDERS --}}
    <div x-show="section === 'transactions' || section === 'overview'" class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <x-admin.card title="Record Offline Payment" subtitle="Settle unpaid or partial orders" icon="banknote">
                <div class="max-h-96 space-y-3 overflow-y-auto pr-1">
                    @forelse($unpaidOrders as $order)
                        @php
                            $paid = (float) $order->payments->sum('amount');
                            $due = max(0, (float) $order->total_amount - $paid);
                        @endphp
                        <form method="POST" action="{{ route('admin.orders.payments.store', $order) }}" class="rounded-xl border border-[#F1E3EA] bg-[#FFF5F8]/50 p-3.5">
                            @csrf
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-[#85134B] hover:underline">
                                    {{ $order->public_ref }} · {{ $order->customer_name }}
                                </a>
                                <span class="font-bold text-[#E9A23B]">Due {{ $currency }}{{ number_format($due, 2) }}</span>
                            </div>
                            <div class="mt-2.5 grid gap-2 sm:grid-cols-3">
                                <input name="amount" type="number" min="0.01" step="0.01" value="{{ number_format($due, 2, '.', '') }}" required placeholder="Amount" class="admin-input py-2 text-xs">
                                <select name="method" required class="admin-select py-2 text-xs">
                                    @foreach(['cash', 'upi', 'card', 'other'] as $method)
                                        <option value="{{ $method }}">{{ strtoupper($method) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="admin-btn-primary py-2 text-xs">Record</button>
                            </div>
                        </form>
                    @empty
                        <p class="py-6 text-center text-xs text-[#77717A]">All active orders are fully paid.</p>
                    @endforelse
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-7">
            <x-admin.card title="Payment Transactions in Period" icon="arrow-left-right" padding="p-0">
                @if($payments->isEmpty())
                    <div class="p-6">
                        <x-admin.empty-state icon="banknote" title="No payments in this period" description="Recorded cash, UPI, and card payments will appear here." />
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[520px] text-left text-sm">
                            <thead class="admin-table-head">
                                <tr>
                                    <th class="px-5 py-3">Date &amp; Time</th>
                                    <th class="px-3 py-3">Order #</th>
                                    <th class="px-3 py-3">Method</th>
                                    <th class="px-5 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F1E3EA]">
                                @foreach($payments as $payment)
                                    <tr class="hover:bg-[#FFF5F8]/50">
                                        <td class="px-5 py-3 text-xs text-[#77717A]">{{ $payment->paid_at->format('d M Y, h:i A') }}</td>
                                        <td class="px-3 py-3">
                                            <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="font-bold text-[#85134B] hover:underline">
                                                {{ $payment->order?->public_ref ?? '#'.$payment->order_id }}
                                            </a>
                                        </td>
                                        <td class="px-3 py-3"><x-admin.badge variant="pink">{{ strtoupper($payment->method) }}</x-admin.badge></td>
                                        <td class="px-5 py-3 text-right font-bold text-[#198754]">{{ $currency }}{{ number_format((float) $payment->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>

    {{-- SECTION 5: FINANCIAL REPORTS --}}
    <div x-show="section === 'reports'">
        <x-admin.card title="Daily Financial Summary Report" subtitle="{{ $from }} to {{ $to }}" icon="bar-chart-3" padding="p-0">
            <x-slot:headerActions>
                <a href="{{ route('admin.accounting.export', ['from' => $from, 'to' => $to]) }}" class="admin-btn-primary py-1.5 text-xs">
                    <x-admin.icon name="download" class="h-3.5 w-3.5" />
                    <span>Download CSV</span>
                </a>
            </x-slot:headerActions>

            @if($dailyReport->isEmpty())
                <div class="p-6">
                    <x-admin.empty-state icon="bar-chart-3" title="No financial activity in range" description="Adjust the date filter above to generate a daily sales and expense breakdown." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[540px] text-left text-sm">
                        <thead class="admin-table-head">
                            <tr>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-3 py-3.5">Payments</th>
                                <th class="px-3 py-3.5 text-right">Collected Sales</th>
                                <th class="px-3 py-3.5 text-right">Expenses</th>
                                <th class="px-5 py-3.5 text-right">Net Cashflow</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1E3EA]">
                            @foreach($dailyReport as $row)
                                <tr class="hover:bg-[#FFF5F8]/50">
                                    <td class="px-5 py-3.5 font-semibold text-[#24212A]">{{ \Illuminate\Support\Carbon::parse($row['date'])->format('D, d M Y') }}</td>
                                    <td class="px-3 py-3.5 text-xs text-[#77717A]">{{ $row['count'] }} transactions</td>
                                    <td class="px-3 py-3.5 text-right font-semibold text-[#198754]">{{ $currency }}{{ number_format((float) $row['sales'], 2) }}</td>
                                    <td class="px-3 py-3.5 text-right font-semibold text-[#DC3545]">{{ $currency }}{{ number_format((float) $row['expenses'], 2) }}</td>
                                    <td class="px-5 py-3.5 text-right font-bold {{ (float) $row['net'] >= 0 ? 'text-[#24212A]' : 'text-[#DC3545]' }}">
                                        {{ $currency }}{{ number_format((float) $row['net'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-admin.card>
    </div>
</div>
@endsection
