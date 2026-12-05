<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipLevelSeeder extends Seeder
{
    public function run(): void
    {
        \App\Domains\Membership\Models\MembershipLevel::insert([
            [
                'level_name_en' => 'Bronze',
                'level_name_ar' => 'برونزي',
                'discount_percentage' => 0,
                'threshold_sar' => 0,
                'color' => '#CD7F32',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'level_name_en' => 'Silver',
                'level_name_ar' => 'فضي',
                'discount_percentage' => 5,
                'threshold_sar' => 10000,
                'color' => '#C0C0C0',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'level_name_en' => 'Gold',
                'level_name_ar' => 'ذهبي',
                'discount_percentage' => 10,
                'threshold_sar' => 50000,
                'color' => '#FFD700',
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'level_name_en' => 'Platinum',
                'level_name_ar' => 'بلاتيني',
                'discount_percentage' => 12,
                'threshold_sar' => 150000,
                'color' => '#E5E4E2',
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'level_name_en' => 'Diamond',
                'level_name_ar' => 'ماسي',
                'discount_percentage' => 15,
                'threshold_sar' => 500000,
                'color' => '#B9F2FF',
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'level_name_en' => 'Elite',
                'level_name_ar' => 'نخبة',
                'discount_percentage' => 18,
                'threshold_sar' => 1000000,
                'color' => '#FFD700',
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
