<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DiscountService
{
    /**
     * Calculate discount pipeline: Membership -> Coupon -> VAT.
     * Returns a full breakdown of all discount calculations.
     *
     * Pipeline order: Subtotal -> membership discount -> coupon discount -> VAT.
     * All amounts are rounded to 2 decimals using BCMath for financial safety.
     */
    public static function calculatePipeline(
        float $subtotal,
        float $membershipDiscountPct,
        float $couponDiscountPct,
        float $taxRatePct
    ): array {
        $subtotalAmount = (float) bcadd((string) $subtotal, '0', 2);

        // Step 1: Membership discount applied first (on raw subtotal)
        $membershipDiscountAmount = (float) bcdiv(
            bcmul((string) $subtotalAmount, (string) $membershipDiscountPct, 4),
            '100',
            2
        );
        $afterMembership = (float) self::bcmax('0', bcsub((string) $subtotalAmount, (string) $membershipDiscountAmount, 2));

        // Step 2: Coupon discount applied on post-membership amount
        $couponDiscountAmount = (float) bcdiv(
            bcmul((string) $afterMembership, (string) $couponDiscountPct, 4),
            '100',
            2
        );
        $afterCoupon = (float) self::bcmax('0', bcsub((string) $afterMembership, (string) $couponDiscountAmount, 2));

        // Step 3: VAT applied on post-coupon amount (tax-inclusive total)
        $taxAmount = (float) bcdiv(
            bcmul((string) $afterCoupon, (string) $taxRatePct, 4),
            '100',
            2
        );
        $grandTotal = (float) bcadd((string) $afterCoupon, (string) $taxAmount, 2);

        return [
            'subtotal' => $subtotalAmount,
            'membership_discount_pct' => $membershipDiscountPct,
            'membership_discount_amount' => $membershipDiscountAmount,
            'after_membership' => $afterMembership,
            'coupon_discount_pct' => $couponDiscountPct,
            'coupon_discount_amount' => $couponDiscountAmount,
            'after_coupon' => $afterCoupon,
            'tax_rate_pct' => $taxRatePct,
            'tax_amount' => $taxAmount,
            'grand_total' => $grandTotal,
        ];
    }

    /**
     * Validate a discount code for an order amount.
     */
    public static function validateCode(string $code, float $orderAmount): array
    {
        $codeRecord = DB::table('discount_codes')
            ->where('code', $code)
            ->where('status', 'active')
            ->first();

        if (! $codeRecord) {
            return ['valid' => false, 'message' => 'Invalid discount code'];
        }

        if ($codeRecord->expires_at && $codeRecord->expires_at < now()) {
            return ['valid' => false, 'message' => 'Discount code has expired'];
        }

        if ($codeRecord->max_uses !== null && (int) $codeRecord->uses_count >= (int) $codeRecord->max_uses) {
            return ['valid' => false, 'message' => 'Discount code usage limit reached'];
        }

        // min_order_amount may not exist on older schemas; guard against it.
        $minOrderAmount = property_exists($codeRecord, 'min_order_amount') && $codeRecord->min_order_amount
            ? (float) $codeRecord->min_order_amount
            : 0.0;

        if ($minOrderAmount > 0 && $orderAmount < $minOrderAmount) {
            return [
                'valid' => false,
                'message' => 'Minimum order amount of ' . $minOrderAmount . ' required',
            ];
        }

        return [
            'valid' => true,
            'discount_pct' => (float) $codeRecord->discount_pct,
            'discount_amount' => $codeRecord->discount_amount ? (float) $codeRecord->discount_amount : null,
            'code' => $codeRecord->code,
            'id' => (int) $codeRecord->id,
        ];
    }

    /**
     * Increment discount code usage count (only called on successful order).
     */
    public static function incrementUsage(int $codeId): void
    {
        DB::table('discount_codes')
            ->where('id', $codeId)
            ->increment('uses_count');

        Log::info('Discount code usage incremented', ['discount_code_id' => $codeId]);
    }

    /**
     * bcmax polyfill for non-negative clamp.
     */
    private static function bcmax(string $a, string $b): string
    {
        return bccomp($a, $b) >= 0 ? $a : $b;
    }
}
