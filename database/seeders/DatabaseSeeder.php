<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membership Levels (6 tiers) — using actual schema columns
        DB::table('membership_levels')->insertOrIgnore([
            ['id'=>1,'level_name_i18n'=>json_encode(['en'=>'Bronze','ar'=>'برونزي']),  'threshold_sar'=>0,      'discount_percentage'=>0,  'color'=>'#CD7F32','sort_order'=>1,'benefits_json'=>'{}','created_at'=>now(),'updated_at'=>now()],
            ['id'=>2,'level_name_i18n'=>json_encode(['en'=>'Silver','ar'=>'فضي']),     'threshold_sar'=>10000,  'discount_percentage'=>3,  'color'=>'#C0C0C0','sort_order'=>2,'benefits_json'=>'{}','created_at'=>now(),'updated_at'=>now()],
            ['id'=>3,'level_name_i18n'=>json_encode(['en'=>'Gold','ar'=>'ذهبي']),      'threshold_sar'=>50000,  'discount_percentage'=>6,  'color'=>'#FFD700','sort_order'=>3,'benefits_json'=>'{}','created_at'=>now(),'updated_at'=>now()],
            ['id'=>4,'level_name_i18n'=>json_encode(['en'=>'Platinum','ar'=>'بلاتيني']),'threshold_sar'=>150000,'discount_percentage'=>10, 'color'=>'#E5E4E2','sort_order'=>4,'benefits_json'=>'{}','created_at'=>now(),'updated_at'=>now()],
            ['id'=>5,'level_name_i18n'=>json_encode(['en'=>'Elite','ar'=>'نخبة']),     'threshold_sar'=>300000, 'discount_percentage'=>14, 'color'=>'#6A5ACD','sort_order'=>5,'benefits_json'=>'{}','created_at'=>now(),'updated_at'=>now()],
            ['id'=>6,'level_name_i18n'=>json_encode(['en'=>'Diamond','ar'=>'ماسي']),   'threshold_sar'=>500000, 'discount_percentage'=>18, 'color'=>'#B9F2FF','sort_order'=>6,'benefits_json'=>'{}','created_at'=>now(),'updated_at'=>now()],
        ]);

        // 2. Warehouse Zones — using actual schema columns
        DB::table('warehouse_zones')->insertOrIgnore([
            ['id'=>1,'name'=>'Zone A — Riyadh Central', 'location'=>'Riyadh','total_capacity_m2'=>500,  'available_capacity_m2'=>480,  'rate_per_m2_day'=>2.50,'min_size_m2'=>10,'features_json'=>json_encode(['power','racking','security','climate']),'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['id'=>2,'name'=>'Zone B — Jeddah Port',    'location'=>'Jeddah','total_capacity_m2'=>800,  'available_capacity_m2'=>750,  'rate_per_m2_day'=>2.80,'min_size_m2'=>10,'features_json'=>json_encode(['power','racking','security']),          'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['id'=>3,'name'=>'Zone C — Yanbu Industrial','location'=>'Yanbu','total_capacity_m2'=>1000, 'available_capacity_m2'=>900,  'rate_per_m2_day'=>1.90,'min_size_m2'=>10,'features_json'=>json_encode(['power','security']),                    'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
        ]);

        // 3. System Settings — using actual schema columns
        DB::table('system_settings')->insertOrIgnore([
            ['key'=>'default_tax_rate',           'value'=>'15',               'type'=>'number','description'=>'VAT % applied to all orders','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'withdrawal_min_sar',          'value'=>'100',              'type'=>'number','description'=>'Minimum withdrawal amount SAR','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'withdrawal_sla_days',         'value'=>'3',                'type'=>'number','description'=>'Business days to process withdrawal','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'return_window_days',          'value'=>'14',               'type'=>'number','description'=>'Days customer can initiate return','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'order_cancel_window_minutes', 'value'=>'30',               'type'=>'number','description'=>'Minutes to cancel an order','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'platform_name_en',            'value'=>'Product & service','type'=>'string','description'=>'Platform name English','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'platform_name_ar',            'value'=>'المنتج والخدمة',   'type'=>'string','description'=>'Platform name Arabic','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'min_order_sar',               'value'=>'50',               'type'=>'number','description'=>'Minimum order value SAR','updated_by'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);

        // 4. Test Users
        $userId = DB::table('auth_users')->insertGetId([
            'email'             => 'customer@jupi.com',
            'password'          => Hash::make('Jupi2026!'),
            'role_type'         => 'customer',
            'email_verified_at' => now(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        DB::table('customers')->insertOrIgnore([
            'portal_user_id'    => $userId,
            'name'              => 'Test Customer',
            'email'             => 'customer@jupi.com',
            'onboarding_status' => 'approved',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $supplierId = DB::table('auth_users')->insertGetId([
            'email'             => 'supplier@jupi.com',
            'password'          => Hash::make('Jupi2026!'),
            'role_type'         => 'supplier',
            'email_verified_at' => now(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        DB::table('suppliers')->insertOrIgnore([
            'portal_user_id'    => $supplierId,
            'supplier_name'     => 'Jupi Test Supplier',
            'email'             => 'supplier@jupi.com',
            'onboarding_status' => 'approved',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $this->command->info('✅ B2B seed data inserted: 6 membership tiers, 3 warehouse zones, 8 system settings, 2 test users');
    }
}
