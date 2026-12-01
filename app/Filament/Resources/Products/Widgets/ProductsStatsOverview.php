<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductsStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalSkus = Product::query()->count();
        $activeSkus = Product::query()->where('is_active', true)->count();
        $lowStock = Product::query()
            ->where('is_active', true)
            ->where('current_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'low_stock_threshold')
            ->count();
        $outOfStock = Product::query()
            ->where('is_active', true)
            ->where('current_stock', '<=', 0)
            ->count();

        return [
            Stat::make('Total SKU Listings', (string) $totalSkus)
                ->description('Catalog produce items')
                ->color('primary'),
            Stat::make('Active in App', (string) $activeSkus)
                ->description('Visible for ordering')
                ->color('success'),
            Stat::make('Low Stock Alert', (string) $lowStock)
                ->description('At or below threshold')
                ->color($lowStock > 0 ? 'warning' : 'success'),
            Stat::make('Out of Stock', (string) $outOfStock)
                ->description('Requires mandi restock')
                ->color($outOfStock > 0 ? 'danger' : 'success'),
        ];
    }
}
