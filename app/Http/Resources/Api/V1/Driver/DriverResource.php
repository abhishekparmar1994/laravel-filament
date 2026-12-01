<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Driver;

use App\Models\DeliveryBoy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DeliveryBoy
 */
class DriverResource extends JsonResource
{
    /**
     * @param  array<string, mixed>|null  $todayStats
     */
    public function __construct(
        DeliveryBoy $resource,
        private readonly ?array $todayStats = null,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'mobile' => $this->mobile,
            'photo_url' => $this->photo_url,
            'vehicle_type' => $this->vehicle_type,
            'vehicle_number' => $this->vehicle_number,
            'duty_status' => $this->status,
            'is_active' => $this->is_active,
            'assigned_area_ids' => $this->assigned_area_ids ?? [],
            'today_stats' => $this->todayStats,
        ], static fn (mixed $val): bool => $val !== null);
    }
}
