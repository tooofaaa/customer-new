<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StorageFeeChargeJob extends Command
{
    protected $signature = 'warehouse:storage-fee';
    protected $description = 'Charge monthly storage fees to supplier wallets';

    public function handle(): int
    {
        $systemActorId = DB::table('auth_users')
            ->where('role_type', 'admin')
            ->value('id')
            ?? DB::table('auth_users')->min('id');

        if (! $systemActorId) {
            $this->error('No auth user available to attribute wallet transactions.');
            return self::FAILURE;
        }

        $bookings = DB::table('warehouse_bookings')
            ->where('status', 'confirmed')
            ->whereNotNull('supplier_id')
            ->get();

        foreach ($bookings as $booking) {
            // Fee = monthly proportion of total_cost
            $fee = round((float)$booking->total_cost / 12, 2);

            $supplierWallet = DB::table('supplier_wallets')->where('supplier_id', $booking->supplier_id)->first();

            if ($supplierWallet && $supplierWallet->balance >= $fee) {
                DB::table('supplier_wallets')
                    ->where('supplier_id', $booking->supplier_id)
                    ->decrement('balance', $fee);

                DB::table('wallet_transactions')->insert([
                    'wallet_type' => 'supplier',
                    'wallet_id' => $supplierWallet->id,
                    'type' => 'debit',
                    'amount' => $fee,
                    'balance_before' => $supplierWallet->balance,
                    'balance_after' => $supplierWallet->balance - $fee,
                    'reference_type' => 'storage_fee',
                    'reference_id' => $booking->id,
                    'description' => 'Monthly storage fee for zone ' . $booking->zone_id,
                    'created_by' => $systemActorId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->info("Storage fees charged for {$bookings->count()} booking(s).");
        return self::SUCCESS;
    }
}
