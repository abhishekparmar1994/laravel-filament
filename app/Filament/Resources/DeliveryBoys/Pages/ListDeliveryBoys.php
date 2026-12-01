<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys\Pages;

use App\Filament\Resources\DeliveryBoys\DeliveryBoyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDeliveryBoys extends ListRecords
{
    protected static string $resource = DeliveryBoyResource::class;

    /**
     * @return array<int, CreateAction>
     */
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
