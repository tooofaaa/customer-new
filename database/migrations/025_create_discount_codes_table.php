<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_codes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->string('type')->default('percentage'); // percentage, fixed, free_shipping, product
            $table->decimal('discount_pct', 5, 2);
            $table->decimal('discount_amount', 12, 2)->nullable();
            $table->string('status')->default('active'); // active, inactive, expired
            $table->integer('uses_count')->default(0);
            $table->integer('max_uses')->nullable(); // NULL = unlimited
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_codes');
    }
};
