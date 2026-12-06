<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\AccountingService;
use App\Services\OrderStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request, OrderStatusService $statuses): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:submitted,accepted,preparing,ready,completed,cancelled'],
            'order_type' => ['nullable', 'in:dine_in,pickup,delivery'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $search = trim((string) ($validated['q'] ?? ''));
        $activeStatus = $validated['status'] ?? null;
        $activeOrderType = $validated['order_type'] ?? null;

        $statusCounts = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $orders = Order::query()
            ->with(['items.menuItem.images', 'items.combo.groups.eligibleItems', 'statusHistory', 'payments'])
            ->when($activeStatus, fn ($query, $status) => $query->where('status', $status))
            ->when($activeOrderType, fn ($query, $type) => $query->where('order_type', $type))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('public_ref', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $orders->getCollection()->each(
            fn (Order $order) => $order->setAttribute('next_statuses', $statuses->availableTransitions($order))
        );

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusCounts' => $statusCounts,
            'totalOrdersCount' => array_sum($statusCounts),
            'activeStatus' => $activeStatus,
            'activeOrderType' => $activeOrderType,
            'search' => $search,
        ]);
    }

    public function show(Order $order, OrderStatusService $statuses, AccountingService $accounting): View
    {
        $order->load(['items.menuItem', 'items.variation', 'items.combo.groups.eligibleItems', 'statusHistory.user', 'payments']);
        $order->setAttribute('next_statuses', $statuses->availableTransitions($order));

        $paidCents = $order->payments->sum(fn (OrderPayment $payment): int => $accounting->toCents((string) $payment->amount));
        $totalCents = $accounting->toCents((string) $order->total_amount);
        $dueCents = max(0, $totalCents - $paidCents);

        return view('admin.orders.show', [
            'order' => $order,
            'paidAmount' => $accounting->formatCents($paidCents),
            'dueAmount' => $accounting->formatCents($dueCents),
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderStatusService $statuses): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:submitted,accepted,preparing,ready,completed,cancelled'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $updatedOrder = $statuses->change($order, $validated['status'], $request->user(), $validated['note'] ?? null);

        if ($request->expectsJson()) {
            return response()->json([
                'order_id' => $updatedOrder->id,
                'status' => $updatedOrder->status,
                'next_statuses' => $statuses->availableTransitions($updatedOrder),
                'message' => 'Order status updated.',
            ]);
        }

        return back()->with('success', 'Order status updated.');
    }
}
