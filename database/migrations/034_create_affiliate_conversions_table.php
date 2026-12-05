<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_conversions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('link_id')->constrained('affiliate_links');
            $table->foreignId('affiliate_id')->constrained('affiliates');
            $table->foreignId('customer_id')->constrained('customers');
            $table->string('item_type');
            $table->bigInteger('item_id');
            $table->decimal('sale_amount', 12, 2);
            $table->decimal('commission_pct', 5, 2);
            $table->decimal('commission_amount', 12, 2);
            $table->string('status')->default('confirmed');
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->constrained('auth_users')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_conversions');
    }
};
