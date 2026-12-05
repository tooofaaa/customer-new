<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AffiliateService
{
    public static function recordOrderAffiliation(int $orderId, ?string $affiliateSlug): bool
    {
        if (empty($affiliateSlug)) {
            return false;
        }

        $affiliateLink = DB::table('affiliate_links')
            ->where('slug', $affiliateSlug)
            ->first();

        if (!$affiliateLink) {
            return false;
        }

        $order = DB::table('orders')->where('id', $orderId)->first();
        if (!$order) {
            return false;
        }

        $commissionAmount = round($order->total_cost * ($affiliateLink->commission_rate / 100), 2);

        DB::table('affiliate_conversions')->insert([
            'affiliate_link_id' => $affiliateLink->id,
            'order_id' => $orderId,
            'commission_amount' => $commissionAmount,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return true;
    }

    public static function calculatePendingCommission(int $affiliateId): float
    {
        $total = DB::table('affiliate_conversions')
            ->join('affiliate_links', 'affiliate_conversions.affiliate_link_id', '=', 'affiliate_links.id')
            ->where('affiliate_links.affiliate_id', $affiliateId)
            ->where('affiliate_conversions.status', 'pending')
            ->sum('affiliate_conversions.commission_amount');

        return (float) $total;
    }
}
