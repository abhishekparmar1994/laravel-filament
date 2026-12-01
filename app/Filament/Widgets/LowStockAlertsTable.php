<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageStock;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockAlertsTable extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('stock.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('Low & Out-of-Stock Alerts'))
            ->query(
                Product::query()
                    ->where('is_active', true)
                    ->whereColumn('current_stock', '<=', 'low_stock_threshold')
                    ->orderBy('current_stock')
                    ->limit(10),
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('name_en')->label(__('Product')),
                TextColumn::make('name_local')->label(__('Local Name'))->placeholder('-'),
                TextColumn::make('current_stock')->label(__('Available (kg)'))->badge()->color('danger'),
                TextColumn::make('low_stock_threshold')->label(__('Threshold (kg)')),
            ])
            ->headerActions([
                Action::make('restock')
                    ->label(__('Open Stock Entry'))
                    ->icon(Heroicon::OutlinedArchiveBox)
                    ->url(fn (): string => ManageStock::getUrl())
                    ->visible(fn (): bool => ManageStock::canAccess()),
            ]);
    }
}
