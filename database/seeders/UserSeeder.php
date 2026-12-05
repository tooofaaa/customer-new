<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $adminUser = \App\Domains\Auth\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@jupi-solutions.com',
            'password' => Hash::make('admin123'),
        ]);

        \App\Domains\Organizations\Models\Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@jupi-solutions.com',
            'role' => 'super_admin',
            'portal_user_id' => $adminUser->id,
        ]);

        // Customer user
        $customerUser = \App\Domains\Auth\Models\User::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => Hash::make('password123'),
        ]);

        $customer = \App\Domains\Organizations\Models\Customer::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'company_name' => 'Test Customer LLC',
            'onboarding_status' => 'approved',
            'status' => 'Active',
            'portal_user_id' => $customerUser->id,
        ]);

        \App\Domains\Wallet\Models\CustomerWallet::create([
            'customer_id' => $customer->id,
            'balance' => 5000.00,
            'currency' => 'SAR',
        ]);

        // Supplier user
        $supplierUser = \App\Domains\Auth\Models\User::create([
            'name' => 'Test Supplier',
            'email' => 'supplier@test.com',
            'password' => Hash::make('password123'),
        ]);

        $supplier = \App\Domains\Organizations\Models\Supplier::create([
            'name' => 'Test Supplier',
            'supplier_name' => 'Test Supplier LLC',
            'email' => 'supplier@test.com',
            'onboarding_status' => 'approved',
            'status' => 'Active',
            'account_status' => 'active',
            'verified_at' => now(),
            'portal_user_id' => $supplierUser->id,
        ]);

        \App\Domains\Wallet\Models\SupplierWallet::create([
            'supplier_id' => $supplier->id,
            'balance' => 10000.00,
            'currency' => 'SAR',
        ]);
    }
}
