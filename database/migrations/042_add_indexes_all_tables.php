<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index('customer_id');
            $table->index('supplier_id');
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index('supplier_id');
            $table->index('status');
            $table->index('stock_qty');
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->index(['wallet_type', 'wallet_id']);
            $table->index('created_at');
        });

        Schema::table('warehouse_bookings', function (Blueprint $table) {
            $table->index(['zone_id', 'status']);
            $table->index('customer_id');
            $table->index('supplier_id');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['entity_type', 'entity_id']);
            $table->index('actor_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['customer_id']);
            $table->dropIndex(['supplier_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['supplier_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['stock_qty']);
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropIndex(['wallet_type', 'wallet_id']);
            $table->dropIndex('created_at');
        });

        Schema::table('warehouse_bookings', function (Blueprint $table) {
            $table->dropIndex(['zone_id', 'status']);
            $table->dropIndex('customer_id');
            $table->dropIndex('supplier_id');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'is_read']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['entity_type', 'entity_id']);
            $table->dropIndex('actor_id');
        });
    }
};
