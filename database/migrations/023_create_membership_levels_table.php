<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->json('level_name_i18n'); // {"en": "Diamond", "ar": "ماسي"}
            $table->decimal('discount_percentage', 5, 2);
            $table->decimal('threshold_sar', 15, 2);
            $table->string('color');
            $table->json('benefits_json');
            $table->integer('sort_order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_levels');
    }
};
