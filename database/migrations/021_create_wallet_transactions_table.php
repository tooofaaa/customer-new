<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('wallet_type'); // customer, supplier, affiliate
            $table->bigInteger('wallet_id');
            $table->string('type'); // deposit, withdrawal, order_payment, order_refund, booking_fee, storage_fee, commission, adjustment
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('reference_type'); // order, booking, withdrawal, manual
            $table->bigInteger('reference_id');
            $table->text('description');
            $table->foreignId('created_by')->constrained('auth_users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
