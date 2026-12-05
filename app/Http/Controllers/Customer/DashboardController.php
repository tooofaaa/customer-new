<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\CustomerWallet;
use App\Models\MembershipLevel;
use App\Models\Order;
use App\Models\WarehouseBooking;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $customer = Customer::where('portal_user_id', $user->id)->first();

        $verificationStatus = $customer?->onboarding_status ?? 'incomplete';

        // Default stats for a customer with no record yet.
        $stats = [
            'membership_tier' => 'Standard',
            'membership_delta' => '0 pts to next tier',
            'lifetime_spend' => 0,
            'lifetime_delta' => 'This year',
            'recent_orders_count' => 0,
            'orders_delta' => 'Last 30 days',
            'wallet_balance' => 0,
            'wallet_delta' => 'Available',
            'active_bookings' => 0,
            'bookings_delta' => 'This month',
        ];

        $recentOrders = [];

        if ($customer) {
            // Membership tier & lifetime spend.
            $membership = CustomerMembership::where('customer_id', $customer->id)->first();
            $membershipLevel = $membership?->level;

            if ($membershipLevel) {
                $stats['membership_tier'] = $membershipLevel->name;
                $stats['lifetime_spend'] = (float) $membership->total_spent_sar;
            }

            // Wallet balance.
            $wallet = CustomerWallet::where('customer_id', $customer->id)->first();
            $stats['wallet_balance'] = $wallet?->balance ?? 0;

            // Recent orders (last 5) with supplier name.
            $recentOrders = Order::where('orders.customer_id', $customer->id)
                ->whereNull('orders.deleted_at')
                ->join('suppliers as s', 'orders.supplier_id', '=', 's.id')
                ->select(
                    'orders.po_code',
                    'orders.total_cost as total',
                    'orders.status',
                    'orders.created_at',
                    's.supplier_name'
                )
                ->latest('orders.created_at')
                ->limit(5)
                ->get()
                ->map(fn ($o) => [
                    'po_code' => $o->po_code,
                    'supplier_name' => $o->supplier_name,
                    'total' => (float) $o->total,
                    'status' => $o->status,
                    'created_at' => $o->created_at,
                ])
                ->toArray();

            $stats['recent_orders_count'] = Order::where('orders.customer_id', $customer->id)
                ->whereNull('orders.deleted_at')
                ->count();

            $stats['active_bookings'] = WarehouseBooking::where('customer_id', $customer->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();
        }

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'verificationStatus' => $verificationStatus,
            'recentOrders' => $recentOrders,
            'supplier' => null,
        ]);
    }
}
