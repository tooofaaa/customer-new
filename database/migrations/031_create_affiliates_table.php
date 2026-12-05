<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('portal_user_id')->constrained('auth_users');
            $table->string('name');
            $table->string('email');
            $table->decimal('commission_pct', 5, 2)->default(5);
            $table->string('status')->default('pending'); // pending, approved, declined
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliates');
    }
};
