<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Product Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        TextInput::make('name_en')
                            ->label('Product Name (English)')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, Set $set, ?string $state): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('name_local')
                            ->label('Local Name (Gujarati / Hindi)')
                            ->maxLength(255)
                            ->placeholder('ટામેટા / टमाटर'),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('unit')
                            ->default('kg')
                            ->maxLength(20)
                            ->required(),
                        TextInput::make('freshness_note')
                            ->default('Farm fresh hand-picked daily')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('short_description')
                            ->rows(2)
                            ->columnSpanFull(),
                        FileUpload::make('image_url')
                            ->label('Product Image')
                            ->disk('public')
                            ->directory('products')
                            ->image()
                            ->imageEditor()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),
                Section::make('Pricing & Stock')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('base_price_per_kg')
                            ->label('Base Price (₹ / kg)')
                            ->numeric()
                            ->prefix('₹')
                            ->required(),
                        TextInput::make('yesterday_price_per_kg')
                            ->label('Yesterday Price (₹ / kg)')
                            ->numeric()
                            ->prefix('₹')
                            ->default(0),
                        TextInput::make('low_stock_threshold')
                            ->label('Low Stock Alert (kg)')
                            ->numeric()
                            ->default(5),
                        TextInput::make('opening_stock')
                            ->label('Opening Stock (kg)')
                            ->numeric()
                            ->default(0),
                        TextInput::make('current_stock')
                            ->label('Current Stock (kg)')
                            ->numeric()
                            ->default(0),
                        Toggle::make('allow_out_of_stock_order')
                            ->label('Allow Out-of-Stock Orders')
                            ->default(false),
                        Toggle::make('is_active')
                            ->label('Visible & Active')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Featured on App Home')
                            ->default(false),
                    ]),
                Section::make('Weight / Pack Options')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('weightOptions')
                            ->relationship()
                            ->columns(5)
                            ->defaultItems(0)
                            ->schema([
                                TextInput::make('weight_label')
                                    ->placeholder('500g')
                                    ->required()
                                    ->maxLength(50),
                                TextInput::make('weight_in_kg')
                                    ->numeric()
                                    ->step('0.001')
                                    ->required(),
                                TextInput::make('price')
                                    ->numeric()
                                    ->prefix('₹')
                                    ->required(),
                                Toggle::make('is_custom_price')
                                    ->label('Custom Price')
                                    ->default(false),
                                Toggle::make('is_enabled')
                                    ->label('Enabled')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
