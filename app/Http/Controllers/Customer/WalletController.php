<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Events\WalletTransactionCreated;
use App\Models\Customer;
use App\Models\CustomerWallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class WalletController extends Controller
{
    const WITHDRAWAL_REQUEST_TABLE = 'withdrawal_requests';

    /**
     * Wallet balance + transaction history.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $wallet = CustomerWallet::where('customer_id', $customer->id)->first();

        $balance = $wallet?->balance ?? 0.0;
        $pending = $wallet?->pending ?? 0.0;
        $currency = $wallet?->currency ?? 'SAR';

        $transactions = collect();

        if ($wallet) {
            $transactions = WalletTransaction::where('wallet_id', $wallet->id)
                ->orderByDesc('created_at')
                ->paginate(20)
                ->withQueryString()
                ->through(fn ($t) => [
                    'id' => $t->id,
                    'type' => $t->type,
                    'amount' => (float) $t->amount,
                    'balance_before' => (float) $t->balance_before,
                    'balance_after' => (float) $t->balance_after,
                    'reference_type' => $t->reference_type,
                    'reference_id' => $t->reference_id,
                    'description' => $t->description,
                    'created_at' => $t->created_at,
                ]);
        }

        return Inertia::render('Wallet/Index', [
            'balance' => $balance,
            'pending' => $pending,
            'currency' => $currency,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Request a wallet withdrawal.
     */
    public function requestWithdrawal(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'bank_name' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'iban' => 'required|string|max:255',
        ]);

        $user = $request->user();
        $customer = Customer::where('portal_user_id', $user->id)->firstOrFail();

        $wallet = CustomerWallet::where('customer_id', $customer->id)->first();
        if (! $wallet) {
            return response()->json([
                'success' => false,
                'message' => 'No wallet found.',
            ], 422);
        }

        $walletBalance = (float) $wallet->balance;

        $amount = (float) $validated['amount'];

        // Minimum withdrawal check (outside transaction — cheap read)
        $minWithdrawal = (float) (DB::table('system_settings')->where('key', 'withdrawal_min_sar')->value('value') ?? 100);
        if ($amount < $minWithdrawal) {
            return response()->json(['success'=>false,'message'=>"Minimum withdrawal is {$minWithdrawal} SAR."], 422);
        }

        $slaDays = (int) (DB::table('system_settings')->where('key', 'withdrawal_sla_days')->value('value') ?? 3);

        // ── ATOMIC: lock wallet row, re-read balance, insert request ────────
        try {
            DB::transaction(function () use ($user, $customer, $amount, $slaDays, $validated) {
                // Lock the wallet row for this transaction (prevents concurrent double-spend)
                $wallet = DB::table('customer_wallets')
                    ->where('customer_id', $customer->id)
                    ->lockForUpdate()
                    ->first();

                if (!$wallet || (float) $wallet->balance < $amount) {
                    throw new \Exception('Insufficient balance.');
                }

                // Reserve the amount: move from balance to pending
                DB::table('customer_wallets')
                    ->where('customer_id', $customer->id)
                    ->update([
                        'balance'    => DB::raw('balance - ' . $amount),
                        'pending'    => DB::raw('pending + ' . $amount),
                        'updated_at' => now(),
                    ]);

                DB::table('withdrawal_requests')->insert([
                    'wallet_type'          => 'customer',
                    'owner_portal_user_id' => $user->id,
                    'amount'               => $amount,
                    'bank_name'            => $validated['bank_name'],
                    'account_holder'       => $validated['account_holder'],
                    'iban'                 => $validated['iban'],
                    'status'               => 'pending',
                    'rejection_reason'     => null,
                    'sla_deadline'         => now()->addDays($slaDays),
                    'processed_at'         => null,
                    'processed_by'         => $user->id,
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
            });
        } catch (\Exception $e) {
            return response()->json(['success'=>false,'message'=>$e->getMessage()], 422);
        }

        // Broadcast wallet debit event for realtime notification.
        $newBalance = $walletBalance - $amount;
        event(new WalletTransactionCreated('customer', $wallet->id, 'debit', $amount, $newBalance));

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal request submitted.',
            'amount' => $amount,
            'sla_deadline' => now()->addDays($slaDays),
        ]);
    }
}
