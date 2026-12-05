<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaxService
{
    /**
     * Get the default tax (VAT) rate from system_settings, in percent.
     * Falls back to 15% if no setting is present.
     */
    public static function getRate(): float
    {
        $rate = DB::table('system_settings')
            ->where('key', 'default_tax_rate')
            ->value('value');

        return $rate !== null ? (float) $rate : 15.00;
    }

    /**
     * Calculate tax amount for a given amount at the given rate (default: system rate).
     */
    public static function calculateTax(float $amount, float $ratePct = null): float
    {
        $rate = $ratePct ?? self::getRate();

        return (float) bcdiv(bcmul((string) $amount, (string) $rate, 4), '100', 2);
    }

    /**
     * Calculate amount including tax.
     */
    public static function calculateWithTax(float $amount, float $ratePct = null): float
    {
        $rate = $ratePct ?? self::getRate();
        $taxAmount = self::calculateTax($amount, $rate);

        return (float) bcadd((string) $amount, (string) $taxAmount, 2);
    }
}
