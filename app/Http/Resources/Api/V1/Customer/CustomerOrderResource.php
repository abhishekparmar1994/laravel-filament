<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Customer;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class CustomerOrderResource extends JsonResource
{
    private readonly ?array $razorpayPayload;

    public function __construct(
        mixed $resource,
        mixed $razorpayPayload = null,
    ) {
        parent::__construct($resource);
        $this->razorpayPayload = is_array($razorpayPayload) ? $razorpayPayload : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_filter([
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'delivery_date' => $this->delivery_date?->toDateString(),
            'delivery_slot' => $this->delivery_slot,
            'fulfillment_type' => $this->fulfillment_type,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'subtotal' => (float) $this->subtotal,
            'coupon_code' => $this->coupon_code,
            'discount_amount' => (float) $this->discount_amount,
            'delivery_fee' => (float) $this->delivery_fee,
            'grand_total' => (float) $this->grand_total,
            'delivery_address' => $this->delivery_address_snapshot,
            'customer_notes' => $this->customer_notes,
            'driver' => $this->deliveryBoy ? [
                'name' => $this->deliveryBoy->name,
                'mobile' => $this->deliveryBoy->mobile,
                'vehicle_number' => $this->deliveryBoy->vehicle_number,
            ] : null,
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
            'razorpay' => $this->razorpayPayload,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
