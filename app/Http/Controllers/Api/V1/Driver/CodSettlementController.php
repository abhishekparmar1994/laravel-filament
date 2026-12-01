<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Driver\SubmitCodSettlementRequest;
use App\Http\Resources\Api\V1\Driver\CashSettlementResource;
use App\Models\CashSettlement;
use App\Models\DeliveryBoy;
use App\Support\ApiResponse;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CodSettlementController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');

        $settlements = CashSettlement::query()
            ->with('verifiedBy')
            ->where('delivery_boy_id', $driver->id)
            ->orderByDesc('date')
            ->limit(30)
            ->get();

        $pendingHandover = (float) CashSettlement::query()
            ->where('delivery_boy_id', $driver->id)
            ->where('status', '!=', 'verified')
            ->selectRaw('COALESCE(SUM(cod_collected_amount - submitted_amount), 0) as balance')
            ->value('balance');

        return ApiResponse::ok([
            'pending_handover_amount' => round(max(0.0, $pendingHandover), 2),
            'settlements' => CashSettlementResource::collection($settlements)->resolve($request),
        ]);
    }

    public function submit(SubmitCodSettlementRequest $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $validated = $request->validated();
        $date = (string) ($validated['date'] ?? now()->toDateString());

        $settlement = CashSettlement::query()
            ->where('delivery_boy_id', $driver->id)
            ->whereDate('date', $date)
            ->first();

        if (! $settlement instanceof CashSettlement) {
            throw new DomainException('No COD collection record found for this date.');
        }

        if ($settlement->status === 'verified') {
            throw new DomainException('This settlement has already been verified by admin.');
        }

        $settlement->forceFill([
            'submitted_amount' => (float) $validated['submitted_amount'],
            'status' => 'submitted',
            'notes' => $validated['notes'] ?? $settlement->notes,
        ])->save();

        return ApiResponse::ok(new CashSettlementResource($settlement->refresh()), 'COD settlement submitted for verification.');
    }
}
