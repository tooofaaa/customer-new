<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('system_settings')->insert([
            [
                'key' => 'default_tax_rate',
                'value' => '15.00',
                'type' => 'decimal',
                'description' => 'Saudi VAT rate (%)',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'min_withdrawal_amount',
                'value' => '100.00',
                'type' => 'decimal',
                'description' => 'Minimum wallet withdrawal (SAR)',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'return_window_days',
                'value' => '14',
                'type' => 'integer',
                'description' => 'Days customer can return order',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'booking_min_days',
                'value' => '7',
                'type' => 'integer',
                'description' => 'Minimum warehouse booking duration',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'booking_max_days',
                'value' => '365',
                'type' => 'integer',
                'description' => 'Maximum warehouse booking duration',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'order_cancel_window_min',
                'value' => '30',
                'type' => 'integer',
                'description' => 'Minutes customer can cancel after placing',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'withdrawal_sla_days',
                'value' => '15',
                'type' => 'integer',
                'description' => 'SLA for withdrawal processing (days)',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'low_stock_global',
                'value' => '10',
                'type' => 'integer',
                'description' => 'Default low stock alert threshold',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'document_expiry_alert',
                'value' => '30',
                'type' => 'integer',
                'description' => 'Days before doc expiry to alert',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'platform_name_en',
                'value' => 'Product & service',
                'type' => 'string',
                'description' => 'Platform name EN',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'platform_name_ar',
                'value' => 'منتج و خدمة',
                'type' => 'string',
                'description' => 'Platform name AR',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
