<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehouseZoneSeeder extends Seeder
{
    public function run(): void
    {
        \App\Domains\Warehouse\Models\WarehouseZone::insert([
            [
                'name' => 'Zone A',
                'location' => 'Riyadh',
                'total_capacity_m2' => 500,
                'available_capacity_m2' => 480,
                'rate_per_m2_day' => 2.50,
                'min_size_m2' => 10,
                'features_json' => json_encode(['Racking', 'AC', '24/7 Security']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Zone B',
                'location' => 'Jeddah',
                'total_capacity_m2' => 300,
                'available_capacity_m2' => 300,
                'rate_per_m2_day' => 2.00,
                'min_size_m2' => 10,
                'features_json' => json_encode(['Racking', 'Basic Security']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Yanbu Industrial',
                'location' => 'Yanbu',
                'total_capacity_m2' => 1000,
                'available_capacity_m2' => 900,
                'rate_per_m2_day' => 1.80,
                'min_size_m2' => 10,
                'features_json' => json_encode(['Heavy-duty', 'Crane Access']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
