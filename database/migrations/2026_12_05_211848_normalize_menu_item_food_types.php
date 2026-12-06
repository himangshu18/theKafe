<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('menu_items') || ! Schema::hasColumn('menu_items', 'food_type')) {
            return;
        }

        DB::table('menu_items')
            ->whereIn('food_type', ['chicken', 'non-veg', 'nonveg', 'meat', 'fish', 'mutton'])
            ->update(['food_type' => 'non_veg']);

        DB::table('menu_items')
            ->select(['id', 'name', 'food_type'])
            ->orderBy('id')
            ->chunkById(100, function ($items): void {
                foreach ($items as $item) {
                    if (in_array($item->food_type, ['veg', 'non_veg', 'egg'], true)) {
                        if ($item->food_type === 'veg') {
                            if (preg_match('/\b(chicken|sausage|mutton|fish|prawn|shrimp|bacon|ham|pepperoni|non[\s-]?veg)\b/i', (string) $item->name)) {
                                DB::table('menu_items')->where('id', $item->id)->update(['food_type' => 'non_veg']);
                            } elseif (preg_match('/\begg\b/i', (string) $item->name)) {
                                DB::table('menu_items')->where('id', $item->id)->update(['food_type' => 'egg']);
                            }
                        }

                        continue;
                    }

                    $normalized = match (strtolower((string) $item->food_type)) {
                        'egg' => 'egg',
                        'veg', 'vegetarian' => 'veg',
                        default => 'non_veg',
                    };

                    DB::table('menu_items')->where('id', $item->id)->update(['food_type' => $normalized]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('menu_items') || ! Schema::hasColumn('menu_items', 'food_type')) {
            return;
        }

        DB::table('menu_items')
            ->where('food_type', 'non_veg')
            ->update(['food_type' => 'chicken']);
    }
};
