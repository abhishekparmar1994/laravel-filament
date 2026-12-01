<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryAreas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryAreaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Service Area Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('city')->default('Ahmedabad')->required()->maxLength(100),
                        TextInput::make('pincode')->required()->maxLength(10),
                        Select::make('assigned_delivery_boy_id')
                            ->label('Default Delivery Boy')
                            ->relationship('assignedDeliveryBoy', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('delivery_fee')
                            ->label('Delivery Fee Override (₹)')
                            ->numeric()
                            ->prefix('₹')
                            ->helperText('Leave blank to use global setting.'),
                        TextInput::make('free_delivery_above')
                            ->label('Free Delivery Above Override (₹)')
                            ->numeric()
                            ->prefix('₹')
                            ->helperText('Leave blank to use global setting.'),
                        Toggle::make('is_active')->label('Serviceable')->default(true),
                    ]),
            ]);
    }
}
