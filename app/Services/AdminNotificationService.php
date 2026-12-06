<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminNotificationService
{
    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>|null  $roles
     * @param  array{event_key?: ?string, entity_type?: ?string, entity_id?: ?int, priority?: string, requires_acknowledgement?: bool}  $meta
     */
    public function notifyAdmins(
        string $type,
        string $title,
        string $message,
        array $data = [],
        ?array $roles = null,
        array $meta = []
    ): void {
        $recipients = User::query()
            ->where('is_admin', true)
            ->when($roles !== null, fn ($query) => $query->whereIn('admin_role', $roles))
            ->get(['id']);

        $eventKey = $meta['event_key'] ?? null;

        foreach ($recipients as $recipient) {
            $attributes = [
                'user_id' => $recipient->id,
                'type' => $type,
                'event_key' => $eventKey,
                'entity_type' => $meta['entity_type'] ?? null,
                'entity_id' => $meta['entity_id'] ?? null,
                'priority' => $meta['priority'] ?? 'normal',
                'requires_acknowledgement' => (bool) ($meta['requires_acknowledgement'] ?? false),
                'title' => $title,
                'message' => $message,
                'data' => $data,
            ];

            if ($eventKey !== null) {
                try {
                    AdminNotification::query()->firstOrCreate(
                        [
                            'user_id' => $recipient->id,
                            'event_key' => $eventKey,
                        ],
                        $attributes
                    );
                } catch (QueryException $exception) {
                    if (! str_contains($exception->getMessage(), 'admin_notifications_user_event_unique')
                        && ! str_contains(strtolower($exception->getMessage()), 'unique')) {
                        throw $exception;
                    }
                }

                continue;
            }

            AdminNotification::create($attributes);
        }
    }

    public function notifyOrder(
        Model $order,
        string $type,
        string $title,
        string $message,
        ?string $eventKey = null
    ): void {
        if ($order instanceof Order) {
            $order->loadMissing(['items.menuItem.images', 'items.combo.groups.eligibleItems']);
        }

        $items = $order instanceof Order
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
            : [];

        $resolvedKey = $eventKey ?? ($type === 'new_order'
            ? sprintf('new_order:%s', $order->getKey())
            : sprintf('%s:%s:%s', $type, $order->getKey(), Str::uuid()->toString()));

        $this->notifyAdmins(
            $type,
            $title,
            $message,
            [
                'order_id' => $order->getKey(),
                'public_ref' => $order->getAttribute('public_ref'),
                'order_type' => $order->getAttribute('order_type'),
                'payment_status' => $order->getAttribute('payment_status'),
                'status' => $order->getAttribute('status'),
                'customer_name' => $order->getAttribute('customer_name'),
                'customer_phone' => $order->getAttribute('customer_phone'),
                'total_amount' => (string) $order->getAttribute('total_amount'),
                'received_at' => $order->getAttribute('received_at')?->toIso8601String()
                    ?? $order->getAttribute('created_at')?->toIso8601String(),
                'items_count' => collect($items)->sum('quantity'),
                'items_summary' => $items,
            ],
            ['owner', 'manager', 'cashier', 'kitchen'],
            [
                'event_key' => $resolvedKey,
                'entity_type' => 'order',
                'entity_id' => (int) $order->getKey(),
                'priority' => $type === 'new_order' ? 'urgent' : ($type === 'order_cancelled' ? 'high' : 'normal'),
                'requires_acknowledgement' => $type === 'new_order',
            ]
        );
    }

    public function notifyBooking(
        Model $booking,
        string $type,
        string $title,
        string $message,
        ?string $eventKey = null
    ): void {
        $resolvedKey = $eventKey ?? ($type === 'new_booking'
            ? sprintf('new_booking:%s', $booking->getKey())
            : sprintf('%s:%s:%s', $type, $booking->getKey(), Str::uuid()->toString()));

        $eventDate = $booking instanceof Booking ? $booking->event_date?->format('d M Y') : null;

        $this->notifyAdmins(
            $type,
            $title,
            $message,
            [
                'booking_id' => $booking->getKey(),
                'customer_name' => $booking->getAttribute('customer_name'),
                'customer_phone' => $booking->getAttribute('customer_phone'),
                'party_type' => $booking->getAttribute('party_type'),
                'event_date' => $eventDate,
                'event_time' => $booking->getAttribute('event_time'),
                'guest_count' => $booking->getAttribute('guest_count'),
                'status' => $booking->getAttribute('status'),
            ],
            ['owner', 'manager', 'cashier'],
            [
                'event_key' => $resolvedKey,
                'entity_type' => 'booking',
                'entity_id' => (int) $booking->getKey(),
                'priority' => in_array($type, ['new_booking', 'booking_cancelled'], true) ? 'high' : 'normal',
                'requires_acknowledgement' => false,
            ]
        );
    }

    /**
     * @param  list<string>|null  $roles
     */
    public function notifySystem(string $title, string $message, ?string $eventKey = null, ?array $roles = null): void
    {
        $this->notifyAdmins(
            'system_alert',
            $title,
            $message,
            [],
            $roles,
            [
                'event_key' => $eventKey,
                'entity_type' => 'system',
                'priority' => 'normal',
                'requires_acknowledgement' => false,
            ]
        );
    }
}
