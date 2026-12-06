<?php

namespace Tests\Feature;

use App\Models\Combo;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FoodTypeClassificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_filter_menu_items_by_food_type(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $category = MenuCategory::create([
            'name' => 'Mains',
            'slug' => 'mains',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->post(route('admin.menu.store'), [
                'menu_category_id' => $category->id,
                'name' => 'Paneer Tikka',
                'price' => '149.00',
                'food_type' => 'veg',
                'is_available' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->actingAs($owner)
            ->post(route('admin.menu.store'), [
                'menu_category_id' => $category->id,
                'name' => 'Egg Fried Rice',
                'price' => '119.00',
                'food_type' => 'egg',
                'is_available' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $item = MenuItem::query()->where('name', 'Paneer Tikka')->firstOrFail();

        $this->actingAs($owner)
            ->put(route('admin.menu.update', $item), [
                'menu_category_id' => $category->id,
                'name' => 'Chicken Tikka',
                'price' => '169.00',
                'food_type' => 'non_veg',
                'is_available' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('non_veg', $item->refresh()->food_type);

        $this->actingAs($owner)
            ->get(route('admin.menu.index', ['food_type' => 'non_veg']))
            ->assertOk()
            ->assertSee('Chicken Tikka')
            ->assertSee('NON-VEG')
            ->assertDontSee('Egg Fried Rice');

        $this->actingAs($owner)
            ->get(route('admin.menu.index', ['q' => 'egg']))
            ->assertOk()
            ->assertSee('Egg Fried Rice')
            ->assertSee('EGG')
            ->assertDontSee('Chicken Tikka');
    }

    public function test_invalid_food_type_is_rejected(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $category = MenuCategory::create([
            'name' => 'Snacks',
            'slug' => 'snacks',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->from(route('admin.menu.index'))
            ->post(route('admin.menu.store'), [
                'menu_category_id' => $category->id,
                'name' => 'Mystery Snack',
                'price' => '50.00',
                'food_type' => 'invalid_type',
            ])
            ->assertRedirect(route('admin.menu.index'))
            ->assertSessionHasErrors('food_type');
    }

    public function test_mixed_combo_is_classified_as_mixed_and_not_veg(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $category = MenuCategory::create([
            'name' => 'Combo Items',
            'slug' => 'combo-items',
            'is_active' => true,
        ]);
        $vegItem = MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Veg Burger',
            'price' => '79.00',
            'food_type' => 'veg',
            'is_available' => true,
        ]);
        $nonVegItem = MenuItem::create([
            'menu_category_id' => $category->id,
            'name' => 'Chicken Burger',
            'price' => '119.00',
            'food_type' => 'non_veg',
            'is_available' => true,
        ]);

        $combo = Combo::create([
            'name' => 'Duo Burger Feast',
            'slug' => 'duo-burger-feast',
            'price' => '179.00',
            'kind' => 'meal',
            'is_active' => true,
        ]);
        $group = $combo->groups()->create([
            'name' => 'Choose Burgers',
            'min_select' => 1,
            'max_select' => 2,
            'included_quantity' => 1,
        ]);
        $group->eligibleItems()->sync([
            $vegItem->id => ['price_adjustment' => '0.00'],
            $nonVegItem->id => ['price_adjustment' => '0.00'],
        ]);

        $summary = $combo->fresh('groups.eligibleItems')->foodTypeSummary();
        $this->assertSame('mixed', $summary['classification']);
        $this->assertEqualsCanonicalizing(['veg', 'non_veg'], $summary['types']);

        $this->actingAs($owner)
            ->get(route('admin.combos.index'))
            ->assertOk()
            ->assertSee('Duo Burger Feast')
            ->assertSee('MIXED')
            ->assertSee('Veg Burger')
            ->assertSee('Chicken Burger');

        $this->get(route('order.index'))
            ->assertOk()
            ->assertSee('Duo Burger Feast')
            ->assertSee('MIXED')
            ->assertSee('NON-VEG')
            ->assertSee('VEG');
    }

    public function test_migration_normalizes_legacy_food_types_accurately(): void
    {
        $category = MenuCategory::create([
            'name' => 'Legacy',
            'slug' => 'legacy',
            'is_active' => true,
        ]);

        $chickenId = DB::table('menu_items')->insertGetId([
            'menu_category_id' => $category->id,
            'name' => 'Chicken Wings',
            'price' => '99.00',
            'food_type' => 'chicken',
            'is_available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $eggId = DB::table('menu_items')->insertGetId([
            'menu_category_id' => $category->id,
            'name' => 'Egg Roll',
            'price' => '69.00',
            'food_type' => 'veg',
            'is_available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $vegId = DB::table('menu_items')->insertGetId([
            'menu_category_id' => $category->id,
            'name' => 'Masala Chai',
            'price' => '19.00',
            'food_type' => 'veg',
            'is_available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_05_211848_normalize_menu_item_food_types.php');
        $migration->up();

        $this->assertSame('non_veg', DB::table('menu_items')->where('id', $chickenId)->value('food_type'));
        $this->assertSame('egg', DB::table('menu_items')->where('id', $eggId)->value('food_type'));
        $this->assertSame('veg', DB::table('menu_items')->where('id', $vegId)->value('food_type'));
    }
}
