<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class StockReorderRecommendationJob extends Command
{
    protected $signature = 'stock:reorder';
    protected $description = 'Generate stock reorder recommendations for low-stock products';

    public function handle(): int
    {
        $lowStockProducts = DB::table('products')
            ->where('status', 'active')
            ->whereRaw('stock_qty <= min_stock_alert')
            ->get();

        foreach ($lowStockProducts as $product) {
            \Log::info("Reorder recommendation: {$product->name_en} (SKU: {$product->sku}) - current stock: {$product->stock_qty}, min alert: {$product->min_stock_alert}");
        }

        $this->info("Found {$lowStockProducts->count()} product(s) needing reorder.");
        return self::SUCCESS;
    }
}
