<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ticket_code')->unique();
            $table->string('owner_type'); // customer, supplier
            $table->bigInteger('owner_id');
            $table->string('category'); // Technical, Orders, Payments, Verification, Warehouse, Other
            $table->string('priority')->default('Normal'); // Critical, High, Normal
            $table->string('status')->default('Open'); // Open, InProgress, WaitingCustomer, Resolved, Closed
            $table->string('subject');
            $table->text('notes')->nullable();
            $table->timestamp('sla_deadline')->nullable();
            $table->foreignId('assigned_to')->constrained('admins')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
