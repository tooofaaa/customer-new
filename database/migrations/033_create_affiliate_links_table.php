<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_links', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('affiliate_id')->constrained('affiliates');
            $table->string('slug')->unique();
            $table->string('full_url');
            $table->string('item_type'); // product, category, membership
            $table->bigInteger('item_id');
            $table->integer('conversions')->default(0);
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_links');
    }
};
