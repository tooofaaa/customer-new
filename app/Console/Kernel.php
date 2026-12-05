<?php

namespace App\Console;

use App\Console\Commands\DocumentExpiryAlertJob;
use App\Console\Commands\MonthlyPerformanceScorecardJob;
use App\Console\Commands\StorageFeeChargeJob;
use App\Console\Commands\StockReorderRecommendationJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('documents:expire-alert')->daily();
        $schedule->command('supplier:scorecard')->monthly();
        $schedule->command('warehouse:storage-fee')->monthly();
        $schedule->command('stock:reorder')->daily();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
