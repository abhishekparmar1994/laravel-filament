<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Shared;

use App\Http\Controllers\Controller;
use App\Models\DeliveryArea;
use App\Models\Setting;
use App\Services\OrderPricingService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceabilityController extends Controller
{
    public function __construct(
        private readonly OrderPricingService $pricing,
    ) {}

    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pincode' => ['required', 'string', 'max:10'],
        ]);

        $areas = $this->pricing->serviceableAreasForPincode((string) $validated['pincode']);
        $globalFee = (float) Setting::getValue('default_delivery_fee', '0');
        $globalFreeAbove = (float) Setting::getValue('free_delivery_above', '0');

        return ApiResponse::ok([
            'pincode' => trim((string) $validated['pincode']),
            'serviceable' => $areas->isNotEmpty(),
            'areas' => $areas->map(fn (DeliveryArea $area): array => [
                'id' => $area->id,
                'name' => $area->name,
                'city' => $area->city,
                'pincode' => $area->pincode,
                'delivery_fee' => $area->delivery_fee !== null ? (float) $area->delivery_fee : $globalFee,
                'free_delivery_above' => $area->free_delivery_above !== null ? (float) $area->free_delivery_above : $globalFreeAbove,
            ])->values()->all(),
        ]);
    }
}
