<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockMovementsRelationManager extends RelationManager
{
    protected static string $relationship = 'stockMovements';

    protected static ?string $title = 'Stock Movement Ledger';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reason')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'purchase' => 'success',
                        'order' => 'info',
                        'wastage' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('change_kg')
                    ->label('Delta (kg)')
                    ->sortable(),
                TextColumn::make('balance_after')
                    ->label('Balance (kg)')
                    ->placeholder('-'),
                TextColumn::make('supplier_cost')
                    ->label('Mandi Cost')
                    ->money('INR')
                    ->placeholder('-'),
                TextColumn::make('note')
                    ->limit(50)
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}
