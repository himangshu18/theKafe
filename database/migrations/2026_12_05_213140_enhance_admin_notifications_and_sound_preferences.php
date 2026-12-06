<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admin_notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('admin_notifications', 'event_key')) {
                $table->string('event_key', 120)->nullable()->after('type');
            }
            if (! Schema::hasColumn('admin_notifications', 'entity_type')) {
                $table->string('entity_type', 40)->nullable()->after('event_key');
            }
            if (! Schema::hasColumn('admin_notifications', 'entity_id')) {
                $table->unsignedBigInteger('entity_id')->nullable()->after('entity_type');
            }
            if (! Schema::hasColumn('admin_notifications', 'priority')) {
                $table->string('priority', 20)->default('normal')->after('entity_id');
            }
            if (! Schema::hasColumn('admin_notifications', 'requires_acknowledgement')) {
                $table->boolean('requires_acknowledgement')->default(false)->after('priority');
            }
            if (! Schema::hasColumn('admin_notifications', 'acknowledged_at')) {
                $table->timestamp('acknowledged_at')->nullable()->after('read_at');
            }
            if (! Schema::hasColumn('admin_notifications', 'acknowledged_by')) {
                $table->foreignId('acknowledged_by')->nullable()->after('acknowledged_at')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('admin_notifications', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('acknowledged_by');
            }

            $table->unique(['user_id', 'event_key'], 'admin_notifications_user_event_unique');
            $table->index(['entity_type', 'entity_id'], 'admin_notifications_entity_index');
            $table->index(['user_id', 'requires_acknowledgement', 'acknowledged_at'], 'admin_notifications_ack_index');
        });

        if (! Schema::hasColumn('users', 'notification_preferences')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('notification_preferences')->nullable()->after('admin_role');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'notification_preferences')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('notification_preferences');
            });
        }

        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropIndex('admin_notifications_ack_index');
            $table->dropIndex('admin_notifications_entity_index');
            $table->dropUnique('admin_notifications_user_event_unique');
            $table->dropForeign(['acknowledged_by']);
            $table->dropColumn([
                'event_key',
                'entity_type',
                'entity_id',
                'priority',
                'requires_acknowledgement',
                'acknowledged_at',
                'acknowledged_by',
                'delivered_at',
            ]);
        });
    }
};
