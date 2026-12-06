<?php

namespace Tests\Feature;

use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Combo;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TodaySpecial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_render_all_redesigned_admin_pages(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $category = MenuCategory::create([
            'name' => 'Coffee',
            'slug' => 'coffee',
            'is_active' => true,
        ]);
        $item = MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Cold Coffee',
            'price' => '75.00',
            'food_type' => 'veg',
            'is_available' => true,
        ]);
        $combo = Combo::create([
            'name' => 'Coffee Combo',
            'slug' => 'coffee-combo',
            'price' => '120.00',
            'kind' => 'meal',
            'is_active' => true,
        ]);
        $offer = Offer::create([
            'name' => 'Afternoon Off',
            'discount_type' => 'percentage',
            'discount_value' => '10.00',
            'is_active' => true,
        ]);
        $special = TodaySpecial::create([
            'menu_item_id' => $item->id,
            'title' => 'Barista Pick',
            'special_price' => '65.00',
            'is_active' => true,
        ]);
        $order = Order::create([
            'public_ref' => 'KFREDESIGN001',
            'customer_name' => 'Aarav',
            'customer_phone' => '9876543210',
            'total_amount' => '150.00',
            'discount_amount' => '0.00',
            'status' => 'submitted',
            'source' => 'website',
            'order_type' => 'dine_in',
            'payment_status' => 'unpaid',
            'idempotency_key' => 'redesign-order-key-1',
            'received_at' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $item->id,
            'item_name' => $item->name,
            'quantity' => 2,
            'unit_price' => '75.00',
            'line_total' => '150.00',
        ]);
        Booking::create([
            'customer_name' => 'Meera',
            'customer_phone' => '9123456789',
            'party_type' => 'birthday',
            'event_date' => today()->addDays(2)->toDateString(),
            'event_time' => '18:00',
            'guest_count' => 15,
            'status' => 'pending',
        ]);

        $routes = [
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.orders.show', $order),
            route('admin.bookings.index'),
            route('admin.menu.index'),
            route('admin.menu.index', ['tab' => 'variations']),
            route('admin.menu.customize.edit', $item),
            route('admin.categories.index'),
            route('admin.combos.index'),
            route('admin.combos.create'),
            route('admin.combos.edit', $combo),
            route('admin.offers.index'),
            route('admin.offers.create'),
            route('admin.offers.edit', $offer),
            route('admin.specials.index'),
            route('admin.specials.create'),
            route('admin.specials.edit', $special),
            route('admin.accounting.index'),
            route('admin.accounting.index', ['section' => 'reports']),
            route('admin.staff.index'),
            route('admin.notifications.index'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($owner)->get($url)->assertOk();
        }
    }

    public function test_dashboard_reflects_actual_database_orders_and_revenue(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        Order::create([
            'public_ref' => 'KFREV001',
            'customer_name' => 'Rohan',
            'customer_phone' => '9876543210',
            'total_amount' => '240.00',
            'discount_amount' => '0.00',
            'status' => 'completed',
            'source' => 'website',
            'order_type' => 'pickup',
            'payment_status' => 'paid',
            'idempotency_key' => 'rev-key-1',
            'received_at' => now(),
        ]);
        Order::create([
            'public_ref' => 'KFCANCEL001',
            'customer_name' => 'Cancelled Guest',
            'customer_phone' => '9876543211',
            'total_amount' => '500.00',
            'discount_amount' => '0.00',
            'status' => 'cancelled',
            'source' => 'website',
            'order_type' => 'pickup',
            'payment_status' => 'unpaid',
            'idempotency_key' => 'rev-key-2',
            'received_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('KFREV001')
            ->assertSee('240.00')
            ->assertDontSee('740.00');
    }

    public function test_orders_can_be_filtered_and_bookings_can_be_completed(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        Order::create([
            'public_ref' => 'KFFILTER1',
            'customer_name' => 'Priya',
            'customer_phone' => '9999999999',
            'total_amount' => '100.00',
            'discount_amount' => '0.00',
            'status' => 'preparing',
            'source' => 'website',
            'order_type' => 'dine_in',
            'payment_status' => 'unpaid',
            'idempotency_key' => 'filter-key-1',
            'received_at' => now(),
        ]);
        Order::create([
            'public_ref' => 'KFFILTER2',
            'customer_name' => 'Karan',
            'customer_phone' => '8888888888',
            'total_amount' => '200.00',
            'discount_amount' => '0.00',
            'status' => 'completed',
            'source' => 'website',
            'order_type' => 'pickup',
            'payment_status' => 'paid',
            'idempotency_key' => 'filter-key-2',
            'received_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('admin.orders.index', ['status' => 'preparing', 'q' => 'Priya']))
            ->assertOk()
            ->assertSee('KFFILTER1')
            ->assertDontSee('KFFILTER2');

        $booking = Booking::create([
            'customer_name' => 'Ananya',
            'customer_phone' => '9000000001',
            'party_type' => 'anniversary',
            'event_date' => today()->toDateString(),
            'event_time' => '20:00',
            'guest_count' => 8,
            'status' => 'confirmed',
        ]);

        $this->actingAs($owner)
            ->patch(route('admin.bookings.status', $booking), ['status' => 'completed'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('completed', $booking->refresh()->status);
    }

    public function test_mark_all_notifications_read_only_affects_authenticated_admin(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $manager = User::factory()->create(['is_admin' => true, 'admin_role' => 'manager']);

        $ownerNotif = AdminNotification::create([
            'user_id' => $owner->id,
            'type' => 'new_order',
            'title' => 'Owner Order',
            'message' => 'New order received.',
        ]);
        $managerNotif = AdminNotification::create([
            'user_id' => $manager->id,
            'type' => 'new_order',
            'title' => 'Manager Order',
            'message' => 'New order received.',
        ]);

        $this->actingAs($owner)
            ->patchJson(route('admin.notifications.read-all'))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        $this->assertNotNull($ownerNotif->refresh()->read_at);
        $this->assertNull($managerNotif->refresh()->read_at);
    }

    public function test_category_supports_description_and_image_and_role_guards_hold(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $kitchen = User::factory()->create(['is_admin' => true, 'admin_role' => 'kitchen']);
        $customer = User::factory()->create(['is_admin' => false, 'admin_role' => 'customer']);

        $this->actingAs($owner)
            ->post(route('admin.categories.store'), [
                'name' => 'Signature Shakes',
                'description' => 'Thick café milkshakes.',
                'sort_order' => 2,
                'image' => UploadedFile::fake()->image('shakes.jpg'),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $category = MenuCategory::query()->where('name', 'Signature Shakes')->firstOrFail();
        $this->assertSame('Thick café milkshakes.', $category->description);
        Storage::disk('public')->assertExists($category->image_path);

        $this->actingAs($kitchen)->get(route('admin.menu.index'))->assertForbidden();
        $this->actingAs($kitchen)->get(route('admin.accounting.index'))->assertForbidden();
        $this->actingAs($kitchen)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }
}
