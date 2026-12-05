<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('portal_user_id')->constrained('auth_users');
            $table->string('name');
            $table->string('email');
            $table->string('role')->default('manager'); // super_admin, general_manager, manager_sales, manager_ops, manager_support
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
