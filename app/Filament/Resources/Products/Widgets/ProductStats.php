<?php

namespace App\Filament\Resources\Products\Widgets;

use App\Models\InventoryTransaction;
use App\Models\Product;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1; // show at the top

    protected function getStats(): array
    {
        // Count expired products
        $expiredCount = Product::whereDate('expiration_date', '<', Carbon::today())->count();

        // Count sold products (from transactions)
        $soldCount = InventoryTransaction::where('type', 'sold')->sum('stock_quantity');

        // Count damaged products
        $damagedCount = InventoryTransaction::where('type', 'damaged')->sum('stock_quantity');

        // Count out-of-stock products
        $outOfStockCount = Product::where('stock_quantity', '<=', 0)->count();

        return [
            Stat::make('Expired Products', $expiredCount)
                ->description('Total expired')
                ->color('danger'),

            Stat::make('Sold Products', $soldCount)
                ->description('Total sold')
                ->color('success'),

            Stat::make('Damaged Products', $damagedCount)
                ->description('Total damaged')
                ->color('warning'),

            Stat::make('Out of Stock', $outOfStockCount)
                ->description('Currently unavailable')
                ->color('danger'),
        ];
    }
}
