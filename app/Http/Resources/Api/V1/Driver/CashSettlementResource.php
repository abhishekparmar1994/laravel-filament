<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Driver;

use App\Models\CashSettlement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CashSettlement
 */
class CashSettlementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $collected = (float) $this->cod_collected_amount;
        $submitted = (float) $this->submitted_amount;

        return [
            'id' => $this->id,
            'date' => $this->date?->toDateString(),
            'cod_collected_amount' => $collected,
            'submitted_amount' => $submitted,
            'pending_amount' => round(max(0.0, $collected - $submitted), 2),
            'status' => $this->status,
            'notes' => $this->notes,
            'verified_by' => $this->verifiedBy?->name,
        ];
    }
}
