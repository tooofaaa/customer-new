<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\MembershipLevel;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MembershipController extends Controller
{
    /**
     * Current tier, progress ring data, and benefits matrix.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $spend = MembershipService::getLifetimeSpendSar($customer->id);
        $tier = MembershipService::deriveTier($spend);

        // Current membership record.
        $membership = CustomerMembership::where('customer_id', $customer->id)->first();
        $currentLevel = $membership?->level;

        // All tiers ordered by threshold for the benefits matrix / progress ring.
        $allTiers = MembershipLevel::orderBy('threshold_sar', 'asc')->get()->map(function ($level) use ($spend) {
            return [
                'id' => $level->id,
                'name' => $level->name,
                'threshold' => (float) $level->threshold_sar,
                'discount' => (float) $level->discount_percentage,
                'color' => $level->color,
                'benefits' => $level->benefits_json ?? [],
                'unlocked' => $spend >= (float) $level->threshold_sar,
            ];
        });

        // Progress toward the next tier.
        $currentThreshold = (float) $tier['threshold'];
        $nextTier = $allTiers->firstWhere('unlocked', false);
        $nextThreshold = $nextTier ? (float) $nextTier['threshold'] : null;

        $progress = null;
        if ($nextThreshold && $nextThreshold > $currentThreshold) {
            $progress = [
                'current_spend' => $spend,
                'current_threshold' => $currentThreshold,
                'next_threshold' => $nextThreshold,
                'next_tier_name' => $nextTier['name'],
                'percent' => round(max(0, min(100, (($spend - $currentThreshold) / ($nextThreshold - $currentThreshold)) * 100)), 2),
                'remaining' => round(max(0, $nextThreshold - $spend), 2),
            ];
        } else {
            $progress = [
                'current_spend' => $spend,
                'current_threshold' => $currentThreshold,
                'next_threshold' => null,
                'next_tier_name' => null,
                'percent' => 100,
                'remaining' => 0,
            ];
        }

        return Inertia::render('Membership/Index', [
            'spend' => $spend,
            'tier' => $tier,
            'current_level' => $currentLevel ? [
                'id' => $currentLevel->id,
                'name' => $currentLevel->name,
                'discount' => (float) $currentLevel->discount_percentage,
                'threshold' => (float) $currentLevel->threshold_sar,
                'color' => $currentLevel->color,
                'benefits' => $currentLevel->benefits_json ?? [],
            ] : null,
            'progress' => $progress,
            'tiers' => $allTiers,
        ]);
    }
}
