<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('zone_id')->constrained('warehouse_zones');
            $table->string('requester_type'); // customer, supplier
            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
            $table->integer('size_m2');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('pending'); // pending, confirmed, active, completed, cancelled, rejected
            $table->decimal('total_cost', 12, 2);
            $table->json('requirements_json'); // power, racking, security, climate
            $table->text('admin_notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_bookings');
    }
};
