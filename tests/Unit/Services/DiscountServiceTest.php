<?php

/*
|--------------------------------------------------------------------------
| DiscountServiceTest — pure arithmetic, no DB required
|--------------------------------------------------------------------------
| DiscountService::calculatePipeline() is a pure function (no DB calls).
| We test it directly without booting the Laravel application.
|--------------------------------------------------------------------------
*/

use SpWms\Core\Services\DiscountService;

// ── 1. No discounts — 15 % VAT only ──────────────────────────────────────

test('no discount: 15% VAT applied to full subtotal', function () {
    $result = DiscountService::calculatePipeline(100.0, 0.0, 0.0, 15.0);

    expect($result['subtotal'])->toBe(100.0)
        ->and($result['membership_discount_amount'])->toBe('0.00')
        ->and($result['after_membership'])->toBe('100.00')
        ->and($result['coupon_discount_amount'])->toBe('0.00')
        ->and($result['after_coupon'])->toBe('100.00')
        ->and($result['tax_amount'])->toBe('15.00')
        ->and($result['grand_total'])->toBe('115.00');
});

// ── 2. 5 % membership discount applied before VAT ─────────────────────────

test('5% membership discount reduces base before VAT is applied', function () {
    // Subtotal 100 → membership 5 % → 95.00 → VAT 15 % of 95 = 14.25 → total 109.25
    $result = DiscountService::calculatePipeline(100.0, 5.0, 0.0, 15.0);

    expect($result['membership_discount_amount'])->toBe('5.00')
        ->and($result['after_membership'])->toBe('95.00')
        ->and($result['coupon_discount_amount'])->toBe('0.00')
        ->and($result['tax_amount'])->toBe('14.25')
        ->and($result['grand_total'])->toBe('109.25');
});

// ── 3. 10 % coupon discount applied on the post-membership amount ─────────

test('10% coupon discount is applied on post-membership base, then VAT', function () {
    // No membership → coupon 10 % of 100 = 10 → after_coupon 90 → VAT 13.50 → 103.50
    $result = DiscountService::calculatePipeline(100.0, 0.0, 10.0, 15.0);

    expect($result['membership_discount_amount'])->toBe('0.00')
        ->and($result['coupon_discount_amount'])->toBe('10.00')
        ->and($result['after_coupon'])->toBe('90.00')
        ->and($result['tax_amount'])->toBe('13.50')
        ->and($result['grand_total'])->toBe('103.50');
});

// ── 4. Both membership + coupon: pipeline order is Subtotal → membership → coupon → VAT

test('pipeline: membership first, then coupon, then VAT', function () {
    // 200 × 5 % membership = 10 → after_membership = 190
    // 190 × 10 % coupon = 19 → after_coupon = 171
    // 171 × 15 % VAT = 25.65 → grand_total = 196.65
    $result = DiscountService::calculatePipeline(200.0, 5.0, 10.0, 15.0);

    expect($result['membership_discount_amount'])->toBe('10.00')
        ->and($result['after_membership'])->toBe('190.00')
        ->and($result['coupon_discount_amount'])->toBe('19.00')
        ->and($result['after_coupon'])->toBe('171.00')
        ->and($result['tax_amount'])->toBe('25.65')
        ->and($result['grand_total'])->toBe('196.65');
});

// ── 5. Edge: zero subtotal ────────────────────────────────────────────────

test('zero subtotal produces all-zero pipeline regardless of discount/tax rates', function () {
    $result = DiscountService::calculatePipeline(0.0, 5.0, 10.0, 15.0);

    expect((float) $result['membership_discount_amount'])->toBe(0.0)
        ->and((float) $result['coupon_discount_amount'])->toBe(0.0)
        ->and((float) $result['tax_amount'])->toBe(0.0)
        ->and((float) $result['grand_total'])->toBe(0.0);
});

// ── 6. Edge: discount percentage > 100 % — clamps to 0 (no negative totals) ─

test('discount > 100% clamps post-membership to 0, no negative grand_total', function () {
    // 150 % membership discount on 100 → membershipAmount = 150 → after_membership clamps to 0
    $result = DiscountService::calculatePipeline(100.0, 150.0, 0.0, 15.0);

    expect((float) $result['membership_discount_amount'])->toBe(150.0)
        ->and((float) $result['after_membership'])->toBe(0.0)
        ->and((float) $result['tax_amount'])->toBe(0.0)
        ->and((float) $result['grand_total'])->toBe(0.0);
});

// ── 7. Return array contains all expected keys ────────────────────────────

test('pipeline result contains all required breakdown keys', function () {
    $result = DiscountService::calculatePipeline(100.0, 5.0, 10.0, 15.0);

    $expectedKeys = [
        'subtotal',
        'membership_discount_pct',
        'membership_discount_amount',
        'after_membership',
        'coupon_discount_pct',
        'coupon_discount_amount',
        'after_coupon',
        'tax_rate_pct',
        'tax_amount',
        'grand_total',
    ];

    foreach ($expectedKeys as $key) {
        expect($result)->toHaveKey($key);
    }
});
