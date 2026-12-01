<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliverySlots\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliverySlotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Slot Configuration')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('label')->required()->maxLength(100)->placeholder('8:00 AM - 12:00 PM'),
                        TimePicker::make('start_time')->required(),
                        TimePicker::make('end_time')->required(),
                        TimePicker::make('cutoff_time')->label('Order Cutoff Time'),
                        TextInput::make('max_orders')->numeric()->minValue(1),
                        TextInput::make('sort_order')->numeric()->default(0)->required(),
                        Toggle::make('is_active')->label('Active Slot')->default(true),
                    ]),
            ]);
    }
}
