<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryBoyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make(__('Driver Details'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('mobile')
                            ->label(__('Mobile'))
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label(__('Password'))
                            ->password()
                            ->revealable()
                            ->minLength(6)
                            ->maxLength(255)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Select::make('status')
                            ->label(__('Status'))
                            ->options([
                                'active' => __('Active / On Duty'),
                                'off_duty' => __('Off Duty'),
                            ])
                            ->default('active')
                            ->required(),
                        TextInput::make('vehicle_type')
                            ->label(__('Vehicle Type'))
                            ->placeholder('Two-Wheeler / Tempo')
                            ->maxLength(50),
                        TextInput::make('vehicle_number')
                            ->label(__('Vehicle Number'))
                            ->placeholder('GJ-01-AB-1234')
                            ->maxLength(30),
                        Toggle::make('is_active')
                            ->label(__('Account Active'))
                            ->default(true),
                    ]),
            ]);
    }
}
