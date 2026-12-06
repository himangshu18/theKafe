<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashSession;
use App\Models\CashTransaction;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountingController extends Controller
{
    public function index(Request $request, AccountingService $accounting): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'section' => ['nullable', 'in:overview,expenses,cash,transactions,reports'],
        ]);

        $activeSection = $validated['section'] ?? 'overview';
        $from = Carbon::parse($validated['from'] ?? now()->startOfMonth()->toDateString())->startOfDay();
        $to = Carbon::parse($validated['to'] ?? now()->toDateString())->endOfDay();

        $periodPayments = OrderPayment::query()
            ->with('order')
            ->whereBetween('paid_at', [$from, $to])
            ->latest('paid_at')
            ->get();

        $periodExpenses = Expense::query()
            ->with('category')
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->latest('expense_date')
            ->get();

        $salesCents = $periodPayments->sum(fn (OrderPayment $payment): int => $accounting->toCents((string) $payment->amount));
        $expenseCents = $periodExpenses->sum(fn (Expense $expense): int => $accounting->toCents((string) $expense->amount));

        $cashSalesCents = $periodPayments
            ->where('method', 'cash')
            ->sum(fn (OrderPayment $payment): int => $accounting->toCents((string) $payment->amount));

        $paymentMethodTotals = [];
        foreach (['cash', 'upi', 'card', 'other'] as $method) {
            $methodCents = $periodPayments
                ->where('method', $method)
                ->sum(fn (OrderPayment $payment): int => $accounting->toCents((string) $payment->amount));
            $paymentMethodTotals[$method] = $accounting->formatCents($methodCents);
        }

        $todaySalesCents = OrderPayment::query()
            ->whereDate('paid_at', today())
            ->get(['amount'])
            ->sum(fn (OrderPayment $payment): int => $accounting->toCents((string) $payment->amount));

        $monthSalesCents = OrderPayment::query()
            ->whereBetween('paid_at', [now()->startOfMonth()->startOfDay(), now()->endOfMonth()->endOfDay()])
            ->get(['amount'])
            ->sum(fn (OrderPayment $payment): int => $accounting->toCents((string) $payment->amount));

        $periodOrders = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->get(['source', 'total_amount']);

        $websiteOrdersCount = $periodOrders->where('source', 'website')->count();
        $websiteOrdersCents = $periodOrders->where('source', 'website')->sum(fn (Order $o): int => $accounting->toCents((string) $o->total_amount));
        $offlineOrdersCount = $periodOrders->where('source', '!=', 'website')->count();
        $offlineOrdersCents = $periodOrders->where('source', '!=', 'website')->sum(fn (Order $o): int => $accounting->toCents((string) $o->total_amount));

        $cashSession = CashSession::query()
            ->with(['transactions' => fn ($q) => $q->latest(), 'openedBy'])
            ->whereNull('closed_at')
            ->latest('opened_at')
            ->first();

        $cashSessionInCents = 0;
        $cashSessionOutCents = 0;
        $cashSessionExpectedCents = 0;
        if ($cashSession) {
            $cashSessionInCents = $cashSession->transactions
                ->where('type', 'in')
                ->sum(fn (CashTransaction $tx): int => $accounting->toCents((string) $tx->amount));
            $cashSessionOutCents = $cashSession->transactions
                ->where('type', 'out')
                ->sum(fn (CashTransaction $tx): int => $accounting->toCents((string) $tx->amount));
            $cashSessionExpectedCents = $accounting->toCents((string) $cashSession->opening_cash) + $cashSessionInCents - $cashSessionOutCents;
        }

        $closedCashSessions = CashSession::query()
            ->with(['openedBy', 'closedBy'])
            ->whereNotNull('closed_at')
            ->latest('closed_at')
            ->limit(6)
            ->get();

        // Build daily sales vs expense report from actual period records
        $dailyMap = [];
        foreach ($periodPayments as $payment) {
            $day = $payment->paid_at->toDateString();
            $dailyMap[$day] ??= ['sales' => 0, 'expenses' => 0, 'count' => 0];
            $dailyMap[$day]['sales'] += $accounting->toCents((string) $payment->amount);
            $dailyMap[$day]['count']++;
        }
        foreach ($periodExpenses as $expense) {
            $day = $expense->expense_date->toDateString();
            $dailyMap[$day] ??= ['sales' => 0, 'expenses' => 0, 'count' => 0];
            $dailyMap[$day]['expenses'] += $accounting->toCents((string) $expense->amount);
        }
        krsort($dailyMap);
        $dailyReport = collect($dailyMap)->map(fn (array $row, string $day): array => [
            'date' => $day,
            'count' => $row['count'],
            'sales' => $accounting->formatCents($row['sales']),
            'expenses' => $accounting->formatCents($row['expenses']),
            'net' => $accounting->formatCents($row['sales'] - $row['expenses']),
        ])->values();

        return view('admin.accounting.index', [
            'activeSection' => $activeSection,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'salesTotal' => $accounting->formatCents($salesCents),
            'expenseTotal' => $accounting->formatCents($expenseCents),
            'netTotal' => $accounting->formatCents($salesCents - $expenseCents),
            'cashSalesTotal' => $accounting->formatCents($cashSalesCents),
            'todaySalesTotal' => $accounting->formatCents($todaySalesCents),
            'monthSalesTotal' => $accounting->formatCents($monthSalesCents),
            'paymentMethodTotals' => $paymentMethodTotals,
            'websiteOrdersCount' => $websiteOrdersCount,
            'websiteOrdersTotal' => $accounting->formatCents($websiteOrdersCents),
            'offlineOrdersCount' => $offlineOrdersCount,
            'offlineOrdersTotal' => $accounting->formatCents($offlineOrdersCents),
            'payments' => $periodPayments->take(50),
            'expenses' => $periodExpenses->take(50),
            'categories' => ExpenseCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'cashSession' => $cashSession,
            'cashSessionIn' => $accounting->formatCents($cashSessionInCents),
            'cashSessionOut' => $accounting->formatCents($cashSessionOutCents),
            'cashSessionExpected' => $accounting->formatCents($cashSessionExpectedCents),
            'closedCashSessions' => $closedCashSessions,
            'unpaidOrders' => Order::query()->with('payments')->where('status', '!=', 'cancelled')->whereIn('payment_status', ['unpaid', 'partial'])->latest()->limit(50)->get(),
            'dailyReport' => $dailyReport,
        ]);
    }

    public function storePayment(Request $request, Order $order, AccountingService $accounting): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'method' => ['required', 'in:cash,card,upi,other'],
            'reference' => ['nullable', 'string', 'max:120'],
        ]);

        $accounting->recordPayment($order, $validated, $request->user());

        return back()->with('success', 'Offline payment recorded.');
    }

    public function storeExpense(Request $request, AccountingService $accounting): RedirectResponse
    {
        $validated = $request->validate([
            'expense_category_id' => ['nullable', 'integer', 'exists:expense_categories,id'],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'payment_method' => ['required', 'in:cash,card,upi,other'],
            'vendor' => ['nullable', 'string', 'max:120'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $accounting->recordExpense($validated, $request->user());

        return back()->with('success', 'Expense recorded.');
    }

    public function storeExpenseCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:expense_categories,name'],
        ]);

        ExpenseCategory::create($validated);

        return back()->with('success', 'Expense category added.');
    }

    public function openCashSession(Request $request, AccountingService $accounting): RedirectResponse
    {
        $validated = $request->validate([
            'opening_cash' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
        ]);

        $accounting->openCashSession($request->user(), $validated['opening_cash']);

        return back()->with('success', 'Cash session opened.');
    }

    public function closeCashSession(Request $request, CashSession $cashSession, AccountingService $accounting): RedirectResponse
    {
        $validated = $request->validate([
            'actual_closing_cash' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'closing_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $accounting->closeCashSession(
            $cashSession,
            $request->user(),
            $validated['actual_closing_cash'],
            $validated['closing_notes'] ?? null
        );

        return back()->with('success', 'Cash session closed.');
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = Carbon::parse($validated['from'] ?? now()->startOfMonth()->toDateString())->startOfDay();
        $to = Carbon::parse($validated['to'] ?? now()->toDateString())->endOfDay();
        $payments = OrderPayment::query()->with('order')->whereBetween('paid_at', [$from, $to])->orderBy('paid_at')->get();
        $expenses = Expense::query()->with('category')->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])->orderBy('expense_date')->get();

        return response()->streamDownload(function () use ($payments, $expenses): void {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['type', 'date', 'reference', 'description', 'method', 'amount']);
            foreach ($payments as $payment) {
                fputcsv($file, ['sale', $payment->paid_at->toDateTimeString(), $payment->order->public_ref, 'Order payment', $payment->method, $payment->amount]);
            }
            foreach ($expenses as $expense) {
                fputcsv($file, ['expense', $expense->expense_date->toDateString(), $expense->reference, $expense->category?->name ?: $expense->vendor, $expense->payment_method, '-'.$expense->amount]);
            }
            fclose($file);
        }, sprintf('the-kafe-accounting-%s-to-%s.csv', $from->toDateString(), $to->toDateString()), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
