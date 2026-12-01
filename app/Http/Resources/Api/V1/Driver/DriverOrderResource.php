<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Driver;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class DriverOrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $address = is_array($this->delivery_address_snapshot) ? $this->delivery_address_snapshot : [];
        $amountToCollect = ($this->payment_method === 'cod' && ! $this->cod_collected)
            ? (float) $this->grand_total
            : 0.0;

        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'delivery_date' => $this->delivery_date?->toDateString(),
            'delivery_slot' => $this->delivery_slot,
            'fulfillment_type' => $this->fulfillment_type,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'cod_collected' => $this->cod_collected,
            'amount_to_collect' => round($amountToCollect, 2),
            'subtotal' => (float) $this->subtotal,
            'discount_amount' => (float) $this->discount_amount,
            'delivery_fee' => (float) $this->delivery_fee,
            'grand_total' => (float) $this->grand_total,
            'customer' => [
                'id' => $this->customer?->id,
                'name' => $address['recipient_name'] ?? $this->customer?->name,
                'mobile' => $address['mobile'] ?? $this->customer?->mobile,
            ],
            'delivery_address' => array_merge($address, [
                'google_maps_url' => $this->buildGoogleMapsUrl($address),
            ]),
            'customer_notes' => $this->customer_notes,
            'failure_reason' => $this->failure_reason,
            'cancellation_reason' => $this->cancellation_reason,
            'delivered_at' => $this->timeline['delivered_at'] ?? null,
            'cancelled_at' => $this->timeline['cancelled_at'] ?? null,
            'delivery_failed_at' => $this->timeline['delivery_failed_at'] ?? null,
            'total_weight_kg' => $this->whenLoaded('items', fn (): float => round((float) $this->items->sum(
                fn (OrderItem $item): float => (float) $item->weight_in_kg * (int) $item->quantity,
            ), 3)),
            'items_count' => $this->whenCounted('items', fn (): int => (int) $this->items_count, $this->items->count()),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn (OrderItem $item): array => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product_name_snapshot ?? $item->product?->name_en,
                'product_local_name' => $item->product_local_name_snapshot ?? $item->product?->name_local,
                'weight_label' => $item->weight_label,
                'weight_in_kg' => (float) $item->weight_in_kg,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'line_total' => (float) $item->line_total,
            ])->values()->all()),
            'timeline' => $this->timeline ?? [],
        ];
    }

    /**
     * @param  array<string, mixed>  $address
     */
    private function buildGoogleMapsUrl(array $address): ?string
    {
        if (! empty($address['latitude']) && ! empty($address['longitude'])) {
            return "https://www.google.com/maps/search/?api=1&query={$address['latitude']},{$address['longitude']}";
        }

        $parts = array_filter([
            $address['address_line'] ?? null,
            $address['landmark'] ?? null,
            $address['area_name'] ?? null,
            $address['pincode'] ?? null,
        ]);

        if ($parts === []) {
            return null;
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode(implode(', ', $parts));
    }
}
