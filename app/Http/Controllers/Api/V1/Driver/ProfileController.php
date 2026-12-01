<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Driver\UpdateDeviceTokenRequest;
use App\Http\Requests\Api\V1\Driver\UpdateDutyStatusRequest;
use App\Http\Resources\Api\V1\Driver\DriverResource;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $today = now()->toDateString();

        $todayOrders = Order::query()
            ->where('delivery_boy_id', $driver->id)
            ->whereDate('delivery_date', $today)
            ->get();

        $todayStats = [
            'assigned' => $todayOrders->whereNotIn('status', [Order::STATUS_CANCELLED])->count(),
            'pending' => $todayOrders->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_PREPARING])->count(),
            'out_for_delivery' => $todayOrders->where('status', Order::STATUS_OUT_FOR_DELIVERY)->count(),
            'delivered' => $todayOrders->where('status', Order::STATUS_DELIVERED)->count(),
            'cancelled' => $todayOrders->where('status', Order::STATUS_CANCELLED)->count(),
            'cod_collected_today' => round((float) $todayOrders->where('payment_method', 'cod')->where('cod_collected', true)->sum('grand_total'), 2),
            'cod_to_collect' => round((float) $todayOrders->where('payment_method', 'cod')->where('cod_collected', false)->where('status', '!=', Order::STATUS_CANCELLED)->sum('grand_total'), 2),
        ];

        return ApiResponse::ok([
            'role' => 'driver',
            'user' => new DriverResource($driver, $todayStats),
        ]);
    }

    public function updateDutyStatus(UpdateDutyStatusRequest $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $driver->forceFill(['status' => (string) $request->validated('status')])->save();

        return ApiResponse::ok([
            'role' => 'driver',
            'user' => new DriverResource($driver->refresh()),
        ], 'Duty status updated.');
    }

    public function updateDeviceToken(UpdateDeviceTokenRequest $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $driver->forceFill(['fcm_token' => (string) $request->validated('fcm_token')])->save();

        return ApiResponse::ok(null, 'Device token updated.');
    }
}
