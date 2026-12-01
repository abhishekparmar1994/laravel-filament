<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys;

use App\Filament\Resources\DeliveryBoys\Pages\CreateDeliveryBoy;
use App\Filament\Resources\DeliveryBoys\Pages\EditDeliveryBoy;
use App\Filament\Resources\DeliveryBoys\Pages\ListDeliveryBoys;
use App\Filament\Resources\DeliveryBoys\Schemas\DeliveryBoyForm;
use App\Filament\Resources\DeliveryBoys\Tables\DeliveryBoysTable;
use App\Models\DeliveryBoy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DeliveryBoyResource extends Resource
{
    protected static ?string $model = DeliveryBoy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static string|UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Delivery Boys';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Operations');
    }

    public static function getNavigationLabel(): string
    {
        return __('Delivery Boys');
    }

    public static function getModelLabel(): string
    {
        return __('Delivery Boy');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Delivery Boys');
    }

    public static function form(Schema $schema): Schema
    {
        return DeliveryBoyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DeliveryBoysTable::configure($table);
    }

    /**
     * @return array<string, mixed>
     */
    public static function getPages(): array
    {
        return [
            'index' => ListDeliveryBoys::route('/'),
            'create' => CreateDeliveryBoy::route('/create'),
            'edit' => EditDeliveryBoy::route('/{record}/edit'),
        ];
    }
}
