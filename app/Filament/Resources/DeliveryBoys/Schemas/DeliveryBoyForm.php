<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys\Schemas;

use App\Models\DeliveryArea;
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
                Section::make('Driver Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('mobile')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->minLength(6)
                            ->maxLength(255)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Select::make('status')
                            ->options([
                                'active' => 'Active / On Duty',
                                'off_duty' => 'Off Duty',
                            ])
                            ->default('active')
                            ->required(),
                        TextInput::make('vehicle_type')
                            ->placeholder('Two-Wheeler / Tempo')
                            ->maxLength(50),
                        TextInput::make('vehicle_number')
                            ->placeholder('GJ-01-AB-1234')
                            ->maxLength(30),
                        Select::make('assigned_area_ids')
                            ->label('Assigned Areas')
                            ->multiple()
                            ->options(fn (): array => DeliveryArea::query()->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable()
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Account Active')
                            ->default(true),
                    ]),
            ]);
    }
}
