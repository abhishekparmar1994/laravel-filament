<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryAreas\Pages;

use App\Filament\Resources\DeliveryAreas\DeliveryAreaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDeliveryArea extends CreateRecord
{
    protected static string $resource = DeliveryAreaResource::class;
}
