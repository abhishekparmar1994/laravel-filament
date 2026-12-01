<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys\Pages;

use App\Filament\Resources\DeliveryBoys\DeliveryBoyResource;
use Filament\Resources\Pages\EditRecord;

class EditDeliveryBoy extends EditRecord
{
    protected static string $resource = DeliveryBoyResource::class;
}
