<?php

namespace Tests\Feature;

use App\Models\AdminNotification;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use App\Services\AdminNotificationService;
use App\Services\OrderPlacementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_order_notifies_authorized_staff_idempotently_with_full_snapshot(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $manager = User::factory()->create(['is_admin' => true, 'admin_role' => 'manager']);
        $cashier = User::factory()->create(['is_admin' => true, 'admin_role' => 'cashier']);
        $kitchen = User::factory()->create(['is_admin' => true, 'admin_role' => 'kitchen']);
        $accountant = User::factory()->create(['is_admin' => true, 'admin_role' => 'accountant']);

        $category = MenuCategory::create(['name' => 'Coffee', 'slug' => 'coffee', 'is_active' => true]);
        $item = MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Cold Coffee',
            'description' => 'Chilled creamy house coffee.',
            'price' => '75.00',
            'food_type' => 'veg',
            'image_path' => 'menu/cold-coffee.jpg',
            'is_available' => true,
        ]);

        $order = app(OrderPlacementService::class)->place([
            'customer_name' => 'Aarav',
            'customer_phone' => '9876543210',
            'idempotency_key' => 'notif-idempotency-key-1',
            'items' => [
                ['menu_item_id' => $item->id, 'quantity' => 2],
            ],
        ]);

        // Replaying the same new_order event must not create duplicate notifications
        app(AdminNotificationService::class)->notifyOrder(
            $order,
            'new_order',
            'New order received',
            'Duplicate trigger'
        );

        foreach ([$owner, $manager, $cashier, $kitchen] as $staff) {
            $this->assertSame(1, AdminNotification::query()->where('user_id', $staff->id)->where('type', 'new_order')->count());
        }
        $this->assertSame(0, AdminNotification::query()->where('user_id', $accountant->id)->count());

        $response = $this->actingAs($owner)
            ->getJson(route('admin.notifications.poll'))
            ->assertOk()
            ->assertJsonPath('unacknowledged_count', 1)
            ->assertJsonPath('unacknowledged_orders.0.public_ref', $order->public_ref)
            ->assertJsonPath('unacknowledged_orders.0.customer_name', 'Aarav')
            ->assertJsonPath('unacknowledged_orders.0.customer_phone', '9876543210')
            ->assertJsonPath('unacknowledged_orders.0.payment_status', 'unpaid')
            ->assertJsonPath('unacknowledged_orders.0.items_count', 2)
            ->assertJsonPath('unacknowledged_orders.0.food_type_counts.veg', 2)
            ->assertJsonPath('unacknowledged_orders.0.items.0.name', 'Cold Coffee')
            ->assertJsonPath('unacknowledged_orders.0.items.0.description', 'Chilled creamy house coffee.')
            ->assertJsonPath('unacknowledged_orders.0.items.0.food_type', 'veg');

        $foodTypeCounts = $response->json('unacknowledged_orders.0.food_type_counts');
        $this->assertArrayNotHasKey('non_veg', $foodTypeCounts);
        $this->assertArrayNotHasKey('egg', $foodTypeCounts);
        $this->assertStringContainsString('menu/cold-coffee.jpg', (string) $response->json('unacknowledged_orders.0.items.0.image_url'));
    }

    public function test_multiple_orders_are_tracked_independently_and_acknowledge_does_not_alter_order_status(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $cashier = User::factory()->create(['is_admin' => true, 'admin_role' => 'cashier']);

        $order1 = $this->createOrder('KFMULTI001', 'Riya', '120.00');
        $order2 = $this->createOrder('KFMULTI002', 'Kabir', '240.00');

        $service = app(AdminNotificationService::class);
        $service->notifyOrder($order1, 'new_order', 'New order received', 'Order 1');
        $service->notifyOrder($order2, 'new_order', 'New order received', 'Order 2');

        $ownerNotif1 = AdminNotification::query()
            ->where('user_id', $owner->id)
            ->where('entity_id', $order1->id)
            ->firstOrFail();

        // Owner acknowledges order 1
        $this->actingAs($owner)
            ->patchJson(route('admin.notifications.acknowledge', $ownerNotif1))
            ->assertOk()
            ->assertJsonPath('unacknowledged_count', 1);

        // Order status itself remains submitted; order 2 remains unacknowledged; cashier still has both unacknowledged
        $this->assertSame('submitted', $order1->refresh()->status);
        $this->assertNotNull($ownerNotif1->refresh()->acknowledged_at);
        $this->assertSame($owner->id, $ownerNotif1->acknowledged_by);

        $this->actingAs($cashier)
            ->getJson(route('admin.notifications.poll'))
            ->assertOk()
            ->assertJsonPath('unacknowledged_count', 2);

        // Owner cannot acknowledge cashier's notification
        $cashierNotif = AdminNotification::query()->where('user_id', $cashier->id)->firstOrFail();
        $this->actingAs($owner)
            ->patchJson(route('admin.notifications.acknowledge', $cashierNotif))
            ->assertNotFound();
    }

    public function test_reconnect_catch_up_and_sse_stream_deliver_missed_notifications(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $order1 = $this->createOrder('KFSTREAM001', 'Meera', '90.00');
        $order2 = $this->createOrder('KFSTREAM002', 'Dev', '180.00');

        $service = app(AdminNotificationService::class);
        $service->notifyOrder($order1, 'new_order', 'New order received', 'First order');
        $firstId = (int) AdminNotification::query()->where('user_id', $owner->id)->max('id');

        $service->notifyOrder($order2, 'new_order', 'New order received', 'Missed while offline');

        $this->actingAs($owner)
            ->getJson(route('admin.notifications.poll', ['since_id' => $firstId]))
            ->assertOk()
            ->assertJsonCount(1, 'missed_items')
            ->assertJsonPath('missed_items.0.entity_ref', 'KFSTREAM002');

        $streamResponse = $this->actingAs($owner)
            ->get(route('admin.notifications.stream', ['once' => 1, 'since_id' => $firstId]));

        $streamResponse->assertOk();
        $this->assertStringContainsString('text/event-stream', (string) $streamResponse->headers->get('Content-Type'));
        $content = $streamResponse->streamedContent();
        $this->assertStringContainsString('event: notifications', $content);
        $this->assertStringContainsString('KFSTREAM002', $content);
    }

    public function test_sound_preferences_persist_across_sessions_and_centre_filters_work(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);

        $this->actingAs($owner)
            ->patchJson(route('admin.notifications.preferences'), [
                'sound_enabled' => false,
                'sound_volume' => 0.45,
                'repeat_interval_seconds' => 12,
                'browser_notifications_enabled' => true,
            ])
            ->assertOk()
            ->assertJsonPath('preferences.sound_enabled', false)
            ->assertJsonPath('preferences.sound_volume', 0.45)
            ->assertJsonPath('preferences.repeat_interval_seconds', 12)
            ->assertJsonPath('preferences.browser_notifications_enabled', true);

        $prefs = $owner->refresh()->notificationPreferences();
        $this->assertFalse($prefs['sound_enabled']);
        $this->assertSame(0.45, $prefs['sound_volume']);
        $this->assertSame(12, $prefs['repeat_interval_seconds']);

        AdminNotification::create([
            'user_id' => $owner->id,
            'type' => 'order_cancelled',
            'priority' => 'high',
            'title' => 'Order cancelled',
            'message' => 'Order KFCANC1 was cancelled.',
            'data' => ['order_id' => 99, 'public_ref' => 'KFCANC1'],
        ]);
        AdminNotification::create([
            'user_id' => $owner->id,
            'type' => 'system_alert',
            'priority' => 'normal',
            'title' => 'System maintenance',
            'message' => 'Scheduled backup complete.',
        ]);

        $this->actingAs($owner)
            ->get(route('admin.notifications.index', ['filter' => 'cancelled']))
            ->assertOk()
            ->assertSee('KFCANC1')
            ->assertDontSee('System maintenance');
    }

    private function createOrder(string $ref, string $customer, string $total): Order
    {
        return Order::create([
            'public_ref' => $ref,
            'customer_name' => $customer,
            'customer_phone' => '9876543210',
            'total_amount' => $total,
            'discount_amount' => '0.00',
            'status' => 'submitted',
            'source' => 'website',
            'order_type' => 'pickup',
            'payment_status' => 'unpaid',
            'idempotency_key' => 'key-'.$ref,
            'received_at' => now(),
        ]);
    }
}
