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
            Stat::make(__('Total SKU Listings'), (string) $totalSkus)
                ->description(__('Catalog produce items'))
                ->color('primary'),
            Stat::make(__('Active in App'), (string) $activeSkus)
                ->description(__('Visible for ordering'))
                ->color('success'),
            Stat::make(__('Low Stock Alert'), (string) $lowStock)
                ->description(__('At or below threshold'))
                ->color($lowStock > 0 ? 'warning' : 'success'),
            Stat::make(__('Out of Stock'), (string) $outOfStock)
                ->description(__('Requires mandi restock'))
                ->color($outOfStock > 0 ? 'danger' : 'success'),
        ];
    }
}
