<?php

declare(strict_types=1);

namespace App\Filament\Resources\Customers\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AddressesRelationManager extends RelationManager
{
    protected static string $relationship = 'addresses';

    protected static ?string $title = 'Saved Delivery Addresses';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->badge(),
                TextColumn::make('recipient_name')->placeholder('-'),
                TextColumn::make('address_line')->wrap(),
                TextColumn::make('landmark')->placeholder('-'),
                TextColumn::make('pincode'),
                IconColumn::make('is_default')->label('Default')->boolean(),
            ]);
    }
}
