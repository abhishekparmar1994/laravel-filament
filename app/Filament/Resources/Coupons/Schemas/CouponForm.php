<?php

declare(strict_types=1);

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Coupon Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('code')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state): string => strtoupper(trim((string) $state))),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Select::make('discount_type')
                            ->options([
                                'flat' => 'Flat (₹)',
                                'percent' => 'Percentage (%)',
                            ])
                            ->default('flat')
                            ->required(),
                        TextInput::make('discount_value')
                            ->numeric()
                            ->minValue(0.01)
                            ->required(),
                        TextInput::make('max_discount')
                            ->label('Max Discount Cap (₹)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('min_order_amount')
                            ->label('Min Order Amount (₹)')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('usage_limit')
                            ->label('Global Usage Limit')
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('per_customer_limit')
                            ->label('Per Customer Limit')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required(),
                        DateTimePicker::make('starts_at'),
                        DateTimePicker::make('ends_at'),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ]),
            ]);
    }
}
