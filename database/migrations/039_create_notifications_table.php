<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained('auth_users');
            $table->string('type'); // order_status, wallet, verification, warehouse, low_stock, document_expiry, membership_upgrade
            $table->string('title_en');
            $table->string('title_ar')->nullable();
            $table->text('body_en');
            $table->text('body_ar')->nullable();
            $table->string('reference_type')->nullable();
            $table->bigInteger('reference_id')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
