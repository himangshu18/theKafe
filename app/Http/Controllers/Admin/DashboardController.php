<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TodaySpecial;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, AccountingService $accounting): View
    {
        $user = $request->user();
        $search = trim($request->string('q')->toString());

        $canMenu = $user->canManageMenu();
        $canBookings = $user->canManageBookings();
        $canOrders = $user->canManageOrders();

        $todayRevenueCents = 0;
        $yesterdayRevenueCents = 0;
        $revenueDeltaPercent = null;
        $todayOrdersCount = 0;
        $todayCompletedCount = 0;
        $todayDineInCount = 0;
        $todayPickupCount = 0;
        $todayDeliveryCount = 0;
        $statusDistribution = [];
        $popularItems = collect();
        $recentOrders = null;

        if ($canOrders) {
            $todayOrders = Order::query()
                ->whereDate('created_at', today())
                ->get(['id', 'status', 'order_type', 'total_amount']);

            $todayOrdersCount = $todayOrders->count();
            $todayCompletedCount = $todayOrders->where('status', 'completed')->count();
            $todayDineInCount = $todayOrders->where('order_type', 'dine_in')->count();
            $todayPickupCount = $todayOrders->where('order_type', 'pickup')->count();
            $todayDeliveryCount = $todayOrders->where('order_type', 'delivery')->count();

            $todayRevenueCents = $todayOrders
                ->where('status', '!=', 'cancelled')
                ->sum(fn (Order $order): int => $accounting->toCents((string) $order->total_amount));

            $yesterdayRevenueCents = Order::query()
                ->whereDate('created_at', today()->subDay())
                ->where('status', '!=', 'cancelled')
                ->get(['total_amount'])
                ->sum(fn (Order $order): int => $accounting->toCents((string) $order->total_amount));

            if ($yesterdayRevenueCents > 0) {
                $revenueDeltaPercent = (int) round((($todayRevenueCents - $yesterdayRevenueCents) / $yesterdayRevenueCents) * 100);
            }

            $statusCounts = Order::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

            $totalAllOrders = max(1, array_sum($statusCounts));
            foreach (['submitted', 'accepted', 'preparing', 'ready', 'completed', 'cancelled'] as $statusKey) {
                $count = (int) ($statusCounts[$statusKey] ?? 0);
                $statusDistribution[$statusKey] = [
                    'count' => $count,
                    'percent' => (int) round(($count / $totalAllOrders) * 100),
                ];
            }

            $recentOrders = Order::query()
                ->withCount('items')
                ->withSum('items', 'quantity')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery->where('public_ref', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('customer_phone', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(6)
                ->withQueryString();

            $popularItems = OrderItem::query()
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', '!=', 'cancelled')
                ->select(
                    'order_items.item_name',
                    DB::raw('SUM(order_items.quantity) as total_qty'),
                    DB::raw('SUM(order_items.line_total) as total_sales')
                )
                ->groupBy('order_items.item_name')
                ->orderByDesc('total_qty')
                ->limit(5)
                ->get();
        }

        $now = now();
        $todaySpecials = $canMenu
            ? TodaySpecial::query()
                ->with(['menuItem.images'])
                ->where('is_active', true)
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
                ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
                ->latest()
                ->limit(4)
                ->get()
            : collect();

        $unacknowledgedNotifications = $user->adminNotifications()
            ->unacknowledged()
            ->limit(6)
            ->get();

        $recentNotifications = $user->adminNotifications()
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'search' => $search,
            'menuCount' => $canMenu ? MenuItem::count() : null,
            'menuAddedThisWeek' => $canMenu ? MenuItem::where('created_at', '>=', now()->startOfWeek())->count() : 0,
            'pendingBookings' => $canBookings ? Booking::where('status', 'pending')->count() : null,
            'newBookingsToday' => $canBookings ? Booking::whereDate('created_at', today())->count() : 0,
            'pendingOrders' => $canOrders
                ? Order::whereIn('status', ['submitted', 'accepted', 'preparing', 'ready'])->count()
                : null,
            'todayOrdersCount' => $canOrders ? $todayOrdersCount : null,
            'todayCompletedCount' => $canOrders ? $todayCompletedCount : null,
            'todayDineInCount' => $todayDineInCount,
            'todayPickupCount' => $todayPickupCount,
            'todayDeliveryCount' => $todayDeliveryCount,
            'todayRevenue' => $canOrders ? $accounting->formatCents($todayRevenueCents) : null,
            'revenueDeltaPercent' => $revenueDeltaPercent,
            'statusDistribution' => $statusDistribution,
            'recentOrders' => $recentOrders,
            'recentBookings' => $canBookings ? Booking::latest()->limit(5)->get() : collect(),
            'popularItems' => $popularItems,
            'todaySpecials' => $todaySpecials,
            'unacknowledgedOrdersCount' => $user->adminNotifications()->unacknowledged()->count(),
            'unacknowledgedNotifications' => $unacknowledgedNotifications,
            'recentNotifications' => $recentNotifications,
        ]);
    }
}
