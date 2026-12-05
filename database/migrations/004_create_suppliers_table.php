<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('portal_user_id')->constrained('auth_users');
            $table->string('supplier_name');
            $table->string('name'); // contact person
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('cr_number')->nullable(); // Commercial Registration 10-digit
            $table->string('onboarding_status')->default('incomplete');
            $table->string('status')->default('Pending'); // Pending, Active, Suspended
            $table->string('account_status')->default('pending_email');
            $table->timestamp('verified_at')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('website_url')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
