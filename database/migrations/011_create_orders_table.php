<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('po_code')->unique(); // PO-YYYYMM-NNN
            $table->foreignId('user_id')->constrained('auth_users');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->string('status')->default('Pending');
            $table->decimal('total_cost', 15, 2); // TAX-INCLUSIVE
            $table->decimal('subtotal', 15, 2)->nullable();
            $table->decimal('membership_discount_pct', 5, 2)->default(0);
            $table->decimal('membership_discount_amt', 12, 2)->default(0);
            $table->decimal('coupon_discount_pct', 5, 2)->default(0);
            $table->decimal('coupon_discount_amt', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(15.00);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('membership_tier')->nullable();
            $table->string('coupon_code')->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->foreignId('affiliate_link_id')->nullable()->constrained('affiliate_links');
            $table->text('shipping_address')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_method')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
