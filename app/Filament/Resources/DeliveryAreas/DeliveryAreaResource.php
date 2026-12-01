<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryAreas;

use App\Filament\Resources\DeliveryAreas\Pages\CreateDeliveryArea;
use App\Filament\Resources\DeliveryAreas\Pages\EditDeliveryArea;
use App\Filament\Resources\DeliveryAreas\Pages\ListDeliveryAreas;
use App\Filament\Resources\DeliveryAreas\Schemas\DeliveryAreaForm;
use App\Filament\Resources\DeliveryAreas\Tables\DeliveryAreasTable;
use App\Models\DeliveryArea;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DeliveryAreaResource extends Resource
{
    protected static ?string $model = DeliveryArea::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Customers & Growth';

    protected static ?string $navigationLabel = 'Delivery Areas';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DeliveryAreaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DeliveryAreasTable::configure($table);
    }

    /**
     * @return array<string, mixed>
     */
    public static function getPages(): array
    {
        return [
            'index' => ListDeliveryAreas::route('/'),
            'create' => CreateDeliveryArea::route('/create'),
            'edit' => EditDeliveryArea::route('/{record}/edit'),
        ];
    }
}
