<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawal_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('wallet_type'); // customer, supplier
            $table->foreignId('owner_portal_user_id')->constrained('auth_users');
            $table->decimal('amount', 15, 2);
            $table->string('bank_name');
            $table->string('account_holder');
            $table->string('iban');
            $table->string('status')->default('pending'); // pending, processing, completed, rejected
            $table->string('rejection_reason')->nullable();
            $table->timestamp('sla_deadline');
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->constrained('auth_users')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
    }
};
