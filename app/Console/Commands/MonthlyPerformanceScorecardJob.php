<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MonthlyPerformanceScorecardJob extends Command
{
    protected $signature = 'supplier:scorecard';
    protected $description = 'Calculate monthly performance scorecards for all suppliers';

    public function handle(): int
    {
        $suppliers = DB::table('suppliers')->where('status', 'active')->get();

        foreach ($suppliers as $supplier) {
            $orders = DB::table('orders')
                ->where('supplier_id', $supplier->id)
                ->where('created_at', '>=', Carbon::now()->startOfMonth())
                ->get();

            $totalOrders = $orders->count();
            $confirmedOrders = $orders->where('status', 'Confirmed')->count() + $orders->where('status', 'Shipped')->count() + $orders->where('status', 'Delivered')->count();
            $rejectedOrders  = $orders->where('status', 'rejected')->count();
            $acceptanceRate  = $totalOrders > 0 ? round(($confirmedOrders / $totalOrders) * 100, 2) : 0;

            $grade = match(true) {
                $acceptanceRate >= 95 => 'A+',
                $acceptanceRate >= 85 => 'A',
                $acceptanceRate >= 75 => 'B',
                $acceptanceRate >= 60 => 'C',
                default               => 'D',
            };

            $metrics = json_encode([
                'total_orders'     => $totalOrders,
                'confirmed_orders' => $confirmedOrders,
                'rejected_orders'  => $rejectedOrders,
                'acceptance_rate'  => $acceptanceRate,
            ]);

            $periodStart = Carbon::now()->startOfMonth()->toDateString();
            $periodEnd   = Carbon::now()->endOfMonth()->toDateString();

            DB::table('performance_scorecards')->upsert([
                [
                    'supplier_id'  => $supplier->id,
                    'period_start' => $periodStart,
                    'period_end'   => $periodEnd,
                    'metrics_json' => $metrics,
                    'grade'        => $grade,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
            ], ['supplier_id', 'period_start'], ['metrics_json', 'grade', 'updated_at']);
        }

        $this->info("Performance scorecards calculated for {$suppliers->count()} supplier(s).");
        return self::SUCCESS;
    }
}
