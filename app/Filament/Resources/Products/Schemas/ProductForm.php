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
                Section::make(__('Product Details'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('category_id')
                            ->label(__('Category'))
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('sku')
                            ->label(__('SKU'))
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        TextInput::make('name_en')
                            ->label(__('Product Name (English)'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, Set $set, ?string $state): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('name_local')
                            ->label(__('Local Name (Gujarati / Hindi)'))
                            ->maxLength(255)
                            ->placeholder('ટામેટા / टमाटर'),
                        TextInput::make('slug')
                            ->label(__('Slug'))
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('unit')
                            ->label(__('Unit'))
                            ->default('kg')
                            ->maxLength(20)
                            ->required(),
                        TextInput::make('freshness_note')
                            ->label(__('Freshness Note'))
                            ->default('Farm fresh hand-picked daily')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('short_description')
                            ->label(__('Short Description'))
                            ->rows(2)
                            ->columnSpanFull(),
                        FileUpload::make('image_url')
                            ->label(__('Product Image'))
                            ->disk('public')
                            ->directory('products')
                            ->image()
                            ->imageEditor()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),
                Section::make(__('Pricing & Stock'))
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('base_price_per_kg')
                            ->label(__('Base Price (₹ / kg)'))
                            ->numeric()
                            ->prefix('₹')
                            ->required(),
                        TextInput::make('yesterday_price_per_kg')
                            ->label(__('Yesterday Price (₹ / kg)'))
                            ->numeric()
                            ->prefix('₹')
                            ->default(0),
                        TextInput::make('low_stock_threshold')
                            ->label(__('Low Stock Alert (kg)'))
                            ->numeric()
                            ->default(5),
                        TextInput::make('opening_stock')
                            ->label(__('Opening Stock (kg)'))
                            ->numeric()
                            ->default(0),
                        TextInput::make('current_stock')
                            ->label(__('Current Stock (kg)'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('allow_out_of_stock_order')
                            ->label(__('Allow Out-of-Stock Orders'))
                            ->default(false),
                        Toggle::make('is_active')
                            ->label(__('Visible & Active'))
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label(__('Featured on App Home'))
                            ->default(false),
                    ]),
                Section::make(__('Weight / Pack Options'))
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('weightOptions')
                            ->label(__('Weight Options'))
                            ->relationship()
                            ->columns(5)
                            ->defaultItems(0)
                            ->schema([
                                TextInput::make('weight_label')
                                    ->label(__('Weight Label'))
                                    ->placeholder('500g')
                                    ->required()
                                    ->maxLength(50),
                                TextInput::make('weight_in_kg')
                                    ->label(__('Weight (kg)'))
                                    ->numeric()
                                    ->step('0.001')
                                    ->required(),
                                TextInput::make('price')
                                    ->label(__('Price'))
                                    ->numeric()
                                    ->prefix('₹')
                                    ->required(),
                                Toggle::make('is_custom_price')
                                    ->label(__('Custom Price'))
                                    ->default(false),
                                Toggle::make('is_enabled')
                                    ->label(__('Enabled'))
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
