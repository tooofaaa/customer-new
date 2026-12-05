<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'name' => 'Administrator', 'slug' => 'system-administrator', 'description' => 'Full system access with all permissions.', 'owner_export' => null, 'owner_export' => null],
            ['id' => 2, 'name' => 'Manager', 'slug' => 'system-manager', 'description' => 'Can manage inventory, orders, categories, and view reports.', 'owner_export' => null, 'owner_export' => null],
            ['id' => 3, 'name' => 'Member', 'slug' => 'system-member', 'description' => 'Basic access to view and manage assigned tasks.', 'owner_export' => null, 'owner_export' => null],
        ];

        foreach ($roles as $role) {
            \App\Domains\Membership\Models\MembershipLevel::create([
                'level_name_en' => $role['name'],
                'level_name_ar' => $role['name'],
                'discount_percentage' => 0,
                'threshold_sar' => 0,
                'color' => '#6366F1',
                'benefits_json' => json_encode(['description' => $role['description']]),
                'sort_order' => $role['id'],
            ]);
        }
    }
}
