<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliverySlots\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DeliverySlotsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->sortable(),
                TextColumn::make('label')->badge(),
                TextColumn::make('cutoff_time')->placeholder('None'),
                TextColumn::make('max_orders')->placeholder('Unlimited'),
                IconColumn::make('is_active')->label('Active')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
