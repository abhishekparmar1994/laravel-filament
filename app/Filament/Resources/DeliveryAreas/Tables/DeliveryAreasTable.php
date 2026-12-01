<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryAreas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DeliveryAreasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('pincode')->badge()->searchable()->sortable(),
                TextColumn::make('city')->sortable(),
                TextColumn::make('assignedDeliveryBoy.name')->label('Default Driver')->placeholder('Unassigned'),
                TextColumn::make('delivery_fee')->money('INR')->placeholder('Default'),
                IconColumn::make('is_active')->label('Active')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Serviceable'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
