<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MembershipService
{
    /**
     * Calculate lifetime spend (SAR) for a customer.
     * Includes all non-cancelled orders: Pending, Confirmed, Processing, Shipped, Delivered.
     * Excludes: Cancelled, Returned, Refunded.
     */
    public static function getLifetimeSpendSar(int $customerId): float
    {
        $spend = DB::table('orders')
            ->where('customer_id', $customerId)
            ->whereRaw('LOWER(status) NOT IN (?, ?, ?)', ['cancelled', 'returned', 'refunded'])
            ->sum('total_cost');

        return (float) ($spend ?? 0);
    }

    /**
     * Derive the applicable membership tier from a spend amount, driven by the
     * membership_levels table (highest threshold <= spend wins).
     */
    public static function deriveTier(float $spend): array
    {
        $tier = DB::table('membership_levels')
            ->where('threshold_sar', '<=', (string) $spend)
            ->orderByDesc('threshold_sar')
            ->first();

        if (! $tier) {
            // Fallback to the lowest (Bronze) tier.
            $tier = DB::table('membership_levels')
                ->orderBy('threshold_sar')
                ->first();
        }

        return [
            'id' => (int) $tier->id,
            'name' => isset($tier->level_name_i18n)
                ? json_decode($tier->level_name_i18n, true)['en'] ?? $tier->level_name_i18n
                : 'Bronze',
            'threshold' => (float) $tier->threshold_sar,
            'discount' => (float) $tier->discount_percentage,
            'color' => $tier->color,
            'benefits' => json_decode($tier->benefits_json ?? '{}', true) ?? [],
        ];
    }

    /**
     * Get tier details by ID.
     */
    public static function getTier(int $tierId): ?array
    {
        $tier = DB::table('membership_levels')->where('id', $tierId)->first();

        return $tier ? $tier->toArray() : null;
    }

    /**
     * Update customer membership tier based on lifetime spend.
     */
    public static function updateCustomerTier(int $customerId): void
    {
        $spend = self::getLifetimeSpendSar($customerId);
        $tier = self::deriveTier($spend);

        DB::table('customer_memberships')
            ->where('customer_id', $customerId)
            ->update([
                'level_id' => $tier['id'],
                'total_spent_sar' => $spend,
                'updated_at' => now(),
            ]);

        Log::info('Customer tier updated', [
            'customer_id' => $customerId,
            'level_id' => $tier['id'],
            'total_spent_sar' => $spend,
        ]);
    }

    /**
     * Admin force-tier for a customer (VIP override).
     */
    public static function forceTier(int $customerId, int $tierId): void
    {
        $spend = self::getLifetimeSpendSar($customerId);

        DB::table('customer_memberships')
            ->where('customer_id', $customerId)
            ->update([
                'level_id' => $tierId,
                'total_spent_sar' => $spend,
                'updated_at' => now(),
            ]);

        Log::info('Customer tier force-updated', [
            'customer_id' => $customerId,
            'tier_id' => $tierId,
        ]);
    }
}
