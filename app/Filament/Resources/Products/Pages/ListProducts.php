<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Widgets\ProductsStatsOverview;
use App\Models\Product;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    /**
     * @return array<int, class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            ProductsStatsOverview::class,
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('All'))
                ->badge(fn (): int => Product::query()->count()),
            'active' => Tab::make(__('Active'))
                ->badge(fn (): int => Product::query()->where('is_active', true)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', true)),
            'low_stock' => Tab::make(__('Low Stock'))
                ->badge(fn (): int => Product::query()->where('is_active', true)->where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'low_stock_threshold')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', true)->where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'low_stock_threshold')),
            'out_of_stock' => Tab::make(__('Out of Stock'))
                ->badge(fn (): int => Product::query()->where('is_active', true)->where('current_stock', '<=', 0)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', true)->where('current_stock', '<=', 0)),
            'featured' => Tab::make(__('Featured'))
                ->badge(fn (): int => Product::query()->where('is_featured', true)->count())
                ->badgeColor('primary')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_featured', true)),
        ];
    }

    /**
     * @return array<int, CreateAction>
     */
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
