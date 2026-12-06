<?php

namespace Tests\Feature;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_kitchen_user_can_advance_order_and_the_change_is_recorded(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $kitchen = User::factory()->create(['is_admin' => true, 'admin_role' => 'kitchen']);
        $order = $this->createOrder();

        $this->actingAs($kitchen)
            ->patch(route('admin.orders.status', $order), [
                'status' => 'accepted',
                'note' => 'Kitchen has confirmed the order.',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('accepted', $order->refresh()->status);
        $this->assertNotNull($order->accepted_at);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'old_status' => 'submitted',
            'new_status' => 'accepted',
            'changed_by' => $kitchen->id,
            'note' => 'Kitchen has confirmed the order.',
        ]);
        $this->assertDatabaseHas('admin_notifications', [
            'user_id' => $owner->id,
            'type' => 'order_status_changed',
        ]);
    }

    public function test_invalid_transition_does_not_change_order_or_create_notifications(): void
    {
        $kitchen = User::factory()->create(['is_admin' => true, 'admin_role' => 'kitchen']);
        $order = $this->createOrder();

        $this->actingAs($kitchen)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.status', $order), ['status' => 'preparing'])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHasErrors('status');

        $this->assertSame('submitted', $order->refresh()->status);
        $this->assertDatabaseCount('order_status_histories', 0);
        $this->assertDatabaseCount('admin_notifications', 0);
    }

    public function test_order_queue_renders_mixed_items_summary_images_and_supports_json_status_update(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $category = MenuCategory::create(['name' => 'Mix', 'slug' => 'mix', 'is_active' => true]);

        $nonVegItem = MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Chicken Wings (5 pcs)',
            'price' => '69.00',
            'food_type' => 'non_veg',
            'image_path' => 'menu/chicken-wings.jpg',
            'is_available' => true,
        ]);
        $vegItem = MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Nachos with Cheese Dip',
            'price' => '99.00',
            'food_type' => 'veg',
            'image_path' => null,
            'is_available' => true,
        ]);

        $order = Order::create([
            'public_ref' => 'KFQUEUE100',
            'customer_name' => 'Kaustav',
            'customer_phone' => '8811223344',
            'customer_note' => 'jaldi lage',
            'total_amount' => '267.00',
            'discount_amount' => '0.00',
            'status' => 'submitted',
            'source' => 'website',
            'order_type' => 'pickup',
            'payment_status' => 'unpaid',
            'idempotency_key' => 'queue-test-key-1',
            'received_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $nonVegItem->id,
            'item_name' => $nonVegItem->name,
            'quantity' => 1,
            'unit_price' => '69.00',
            'line_total' => '69.00',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $vegItem->id,
            'item_name' => $vegItem->name,
            'quantity' => 2,
            'unit_price' => '99.00',
            'line_total' => '198.00',
        ]);

        $this->actingAs($owner)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('KFQUEUE100')
            ->assertSee('Customer note:')
            ->assertSee('jaldi lage')
            ->assertSee('Chicken Wings (5 pcs)')
            ->assertSee('menu/chicken-wings.jpg')
            ->assertSee('Nachos with Cheese Dip')
            ->assertSee('Non-Veg: 1')
            ->assertSee('Veg: 2')
            ->assertDontSee('Egg: 0');

        $this->actingAs($owner)
            ->patchJson(route('admin.orders.status', $order), ['status' => 'accepted'])
            ->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('next_statuses.0', 'preparing');
    }

    private function createOrder(): Order
    {
        return Order::create([
            'public_ref' => 'KFTESTSTATUS001',
            'customer_name' => 'Test Customer',
            'customer_phone' => '9876543210',
            'total_amount' => '10.00',
            'discount_amount' => '0.00',
            'status' => 'submitted',
            'source' => 'website',
            'order_type' => 'pickup',
            'payment_status' => 'unpaid',
            'idempotency_key' => 'test-order-status-idempotency-key',
            'received_at' => now(),
        ]);
    }
}
