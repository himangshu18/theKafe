<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'filter' => ['nullable', 'in:all,unread,unacknowledged,new_order,orders,bookings,cancelled,status_update,system'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $user = $request->user();
        $filter = $validated['filter'] ?? 'all';
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;
        $search = trim((string) ($validated['q'] ?? ''));

        $baseQuery = $user->adminNotifications();

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'unread' => (clone $baseQuery)->whereNull('read_at')->count(),
            'unacknowledged' => (clone $baseQuery)->unacknowledged()->count(),
            'new_order' => (clone $baseQuery)->where('type', 'new_order')->count(),
            'bookings' => (clone $baseQuery)->whereIn('type', ['new_booking', 'booking_status_changed', 'booking_cancelled'])->count(),
            'cancelled' => (clone $baseQuery)->whereIn('type', ['order_cancelled', 'booking_cancelled'])->count(),
            'status_update' => (clone $baseQuery)->whereIn('type', ['order_status_changed', 'booking_status_changed'])->count(),
            'system' => (clone $baseQuery)->where('type', 'system_alert')->count(),
        ];

        $notifications = $user->adminNotifications()
            ->with('acknowledgedBy')
            ->when($filter === 'unread', fn ($query) => $query->whereNull('read_at'))
            ->when($filter === 'unacknowledged', fn ($query) => $query->unacknowledged())
            ->when($filter === 'new_order', fn ($query) => $query->where('type', 'new_order'))
            ->when($filter === 'orders', fn ($query) => $query->whereIn('type', ['new_order', 'order_status_changed', 'order_cancelled']))
            ->when($filter === 'bookings', fn ($query) => $query->whereIn('type', ['new_booking', 'booking_status_changed', 'booking_cancelled']))
            ->when($filter === 'cancelled', fn ($query) => $query->whereIn('type', ['order_cancelled', 'booking_cancelled']))
            ->when($filter === 'status_update', fn ($query) => $query->whereIn('type', ['order_status_changed', 'booking_status_changed']))
            ->when($filter === 'system', fn ($query) => $query->where('type', 'system_alert'))
            ->when($dateFrom, fn ($query, $from) => $query->where('created_at', '>=', Carbon::parse($from)->startOfDay()))
            ->when($dateTo, fn ($query, $to) => $query->where('created_at', '<=', Carbon::parse($to)->endOfDay()))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->paginate(30)
            ->withQueryString();

        return view('admin.notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $counts['unread'],
            'unacknowledgedCount' => $counts['unacknowledged'],
            'counts' => $counts,
            'filter' => $filter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'search' => $search,
        ]);
    }

    public function poll(Request $request): JsonResponse
    {
        $sinceId = max(0, (int) $request->query('since_id', 0));

        return response()->json($this->buildPayload($request->user(), $sinceId));
    }

    public function stream(Request $request): StreamedResponse
    {
        $user = $request->user();
        $sinceId = max(
            0,
            (int) ($request->header('Last-Event-ID') ?: $request->query('since_id', 0))
        );
        $once = $request->boolean('once');

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        return response()->stream(function () use ($user, $sinceId, $once): void {
            $cursor = $sinceId;
            $lastStateSignature = '';

            echo "retry: 2500\n\n";
            $this->flushOutput();

            $maxIterations = $once ? 1 : 6;
            for ($i = 0; $i < $maxIterations; $i++) {
                if (connection_aborted()) {
                    break;
                }

                $payload = $this->buildPayload($user, $cursor);
                $signature = sprintf(
                    '%d|%d|%d',
                    $payload['latest_id'],
                    $payload['unread_count'],
                    $payload['unacknowledged_count']
                );

                if ($i === 0 || $signature !== $lastStateSignature || $payload['missed_items'] !== []) {
                    echo sprintf("id: %d\n", $payload['latest_id']);
                    echo "event: notifications\n";
                    echo 'data: '.json_encode($payload, JSON_UNESCAPED_UNICODE)."\n\n";
                    $this->flushOutput();

                    $lastStateSignature = $signature;
                    if ($payload['latest_id'] > $cursor) {
                        $cursor = (int) $payload['latest_id'];
                    }
                } else {
                    echo ": heartbeat\n\n";
                    $this->flushOutput();
                }

                if ($once || $i === $maxIterations - 1) {
                    break;
                }

                usleep(1_500_000);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function markRead(Request $request, AdminNotification $notification): RedirectResponse|JsonResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'unread_count' => $request->user()->adminNotifications()->whereNull('read_at')->count(),
                'unacknowledged_count' => $request->user()->adminNotifications()->unacknowledged()->count(),
            ]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()
            ->adminNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'unread_count' => 0,
                'unacknowledged_count' => $request->user()->adminNotifications()->unacknowledged()->count(),
            ]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    public function acknowledge(Request $request, AdminNotification $notification): RedirectResponse|JsonResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);

        if ($notification->acknowledged_at === null) {
            $notification->update([
                'acknowledged_at' => now(),
                'acknowledged_by' => $request->user()->id,
                'read_at' => $notification->read_at ?? now(),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'acknowledged_id' => $notification->id,
                'unread_count' => $request->user()->adminNotifications()->whereNull('read_at')->count(),
                'unacknowledged_count' => $request->user()->adminNotifications()->unacknowledged()->count(),
            ]);
        }

        return back()->with('success', 'Order alert acknowledged.');
    }

    public function updatePreferences(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'sound_enabled' => ['sometimes', 'boolean'],
            'sound_volume' => ['sometimes', 'numeric', 'min:0.05', 'max:1'],
            'repeat_interval_seconds' => ['sometimes', 'integer', 'min:3', 'max:60'],
            'browser_notifications_enabled' => ['sometimes', 'boolean'],
        ]);

        $user = $request->user();
        $current = $user->notificationPreferences();

        $updated = [
            'sound_enabled' => array_key_exists('sound_enabled', $validated)
                ? (bool) $validated['sound_enabled']
                : $current['sound_enabled'],
            'sound_volume' => array_key_exists('sound_volume', $validated)
                ? round((float) $validated['sound_volume'], 2)
                : $current['sound_volume'],
            'repeat_interval_seconds' => array_key_exists('repeat_interval_seconds', $validated)
                ? (int) $validated['repeat_interval_seconds']
                : $current['repeat_interval_seconds'],
            'browser_notifications_enabled' => array_key_exists('browser_notifications_enabled', $validated)
                ? (bool) $validated['browser_notifications_enabled']
                : $current['browser_notifications_enabled'],
        ];

        $user->update(['notification_preferences' => $updated]);

        if ($request->expectsJson()) {
            return response()->json(['preferences' => $updated]);
        }

        return back()->with('success', 'Notification preferences saved.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPayload(User $user, int $sinceId = 0): array
    {
        $unreadQuery = $user->adminNotifications()->whereNull('read_at');

        $unreadNotifications = (clone $unreadQuery)
            ->limit(20)
            ->get();

        $undeliveredIds = $unreadNotifications
            ->whereNull('delivered_at')
            ->pluck('id')
            ->all();

        if ($undeliveredIds !== []) {
            AdminNotification::query()
                ->whereIn('id', $undeliveredIds)
                ->update(['delivered_at' => now()]);
        }

        $recentNotifications = $user->adminNotifications()
            ->limit(10)
            ->get();

        $missedNotifications = $sinceId > 0
            ? $user->adminNotifications()
                ->where('id', '>', $sinceId)
                ->reorder('id')
                ->limit(50)
                ->get()
            : collect();

        $unacknowledgedNotifications = $user->adminNotifications()
            ->unacknowledged()
            ->reorder('id')
            ->limit(50)
            ->get();

        $orderIds = $unacknowledgedNotifications
            ->pluck('data.order_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $ordersById = $orderIds !== []
            ? Order::query()
                ->with(['items.menuItem.images', 'items.combo.groups.eligibleItems'])
                ->whereIn('id', $orderIds)
                ->get()
                ->keyBy('id')
            : collect();

        $unacknowledgedOrders = $unacknowledgedNotifications
            ->map(function (AdminNotification $notification) use ($ordersById): array {
                $data = $notification->data ?? [];
                $order = isset($data['order_id']) ? $ordersById->get((int) $data['order_id']) : null;

                $items = $order
                    ? $order->items->map(function ($item): array {
                        $foodType = $item->menuItem
                            ? MenuItem::normalizeFoodType($item->menuItem->food_type)
                            : ($item->combo ? ($item->combo->foodTypeSummary()['classification'] ?? 'veg') : 'veg');

                        $imageUrl = $item->menuItem?->imageUrl()
                            ?? ($item->combo?->image_path ? Storage::disk('public')->url($item->combo->image_path) : null);

                        return [
                            'name' => $item->item_name,
                            'description' => $item->menuItem?->description,
                            'food_type' => $foodType,
                            'image_url' => $imageUrl,
                            'quantity' => (int) $item->quantity,
                            'variation' => $item->variation_name,
                            'line_total' => (string) $item->line_total,
                        ];
                    })->values()->all()
                    : ($data['items_summary'] ?? []);

                $foodTypeCounts = [];
                foreach ($items as $itemRow) {
                    $typeKey = $itemRow['food_type'] ?? 'veg';
                    $foodTypeCounts[$typeKey] = ($foodTypeCounts[$typeKey] ?? 0) + (int) ($itemRow['quantity'] ?? 1);
                }

                return [
                    'notification_id' => $notification->id,
                    'order_id' => $order?->id ?? ($data['order_id'] ?? null),
                    'public_ref' => $order?->public_ref ?? ($data['public_ref'] ?? '#'.($data['order_id'] ?? $notification->id)),
                    'customer_name' => $order?->customer_name ?? ($data['customer_name'] ?? 'Customer'),
                    'customer_phone' => $order?->customer_phone ?? ($data['customer_phone'] ?? ''),
                    'order_type' => $order?->order_type ?? ($data['order_type'] ?? 'pickup'),
                    'payment_status' => $order?->payment_status ?? ($data['payment_status'] ?? 'unpaid'),
                    'status' => $order?->status ?? ($data['status'] ?? 'submitted'),
                    'total_amount' => (string) ($order?->total_amount ?? ($data['total_amount'] ?? '0.00')),
                    'items_count' => collect($items)->sum('quantity'),
                    'food_type_counts' => $foodTypeCounts,
                    'items' => $items,
                    'order_time' => ($order?->received_at ?? $order?->created_at ?? $notification->created_at)->format('d M Y, h:i A'),
                    'human_time' => ($order?->received_at ?? $order?->created_at ?? $notification->created_at)->diffForHumans(),
                    'url' => $this->notificationUrl($notification),
                ];
            })
            ->values()
            ->all();

        $latestId = (int) ($user->adminNotifications()->max('id') ?? 0);

        return [
            'unread_count' => (clone $unreadQuery)->count(),
            'unacknowledged_count' => count($unacknowledgedOrders),
            'unacknowledged_orders' => $unacknowledgedOrders,
            'items' => $unreadNotifications->map(fn (AdminNotification $n): array => $this->formatNotification($n))->values()->all(),
            'missed_items' => $missedNotifications->map(fn (AdminNotification $n): array => $this->formatNotification($n))->values()->all(),
            'recent_items' => $recentNotifications->map(fn (AdminNotification $n): array => $this->formatNotification($n))->values()->all(),
            'latest_id' => $latestId,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatNotification(AdminNotification $notification): array
    {
        $data = $notification->data ?? [];

        return [
            'id' => $notification->id,
            'type' => $notification->type,
            'priority' => $notification->priority ?? 'normal',
            'requires_acknowledgement' => (bool) $notification->requires_acknowledgement,
            'is_acknowledged' => $notification->acknowledged_at !== null,
            'title' => $notification->title,
            'message' => $notification->message,
            'order_type' => $data['order_type'] ?? null,
            'entity_ref' => $data['public_ref'] ?? (! empty($data['booking_id']) ? 'Booking #'.$data['booking_id'] : (! empty($data['order_id']) ? 'Order #'.$data['order_id'] : null)),
            'is_read' => $notification->read_at !== null,
            'created_at' => $notification->created_at->toIso8601String(),
            'human_time' => $notification->created_at->diffForHumans(),
            'url' => $this->notificationUrl($notification),
        ];
    }

    private function notificationUrl(AdminNotification $notification): string
    {
        $data = $notification->data ?? [];

        if (! empty($data['order_id'])) {
            return route('admin.orders.show', $data['order_id']);
        }

        if (! empty($data['booking_id'])) {
            return route('admin.bookings.index');
        }

        return route('admin.notifications.index');
    }

    private function flushOutput(): void
    {
        if (ob_get_level() > 0) {
            @ob_flush();
        }
        @flush();
    }
}
