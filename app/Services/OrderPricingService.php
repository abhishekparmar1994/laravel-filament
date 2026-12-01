<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;

/**
 * Calculates delivery fees and free-delivery thresholds for orders.
 */
class OrderPricingService
{
    /**
     * Compute authoritative order totals from server-side prices and global delivery rules.
     *
     * @param  array<int, array{line_total: float}>  $items
     * @return array{subtotal: float, discount_amount: float, delivery_fee: float, grand_total: float}
     */
    public function calculateTotals(
        array $items,
        string $fulfillmentType = 'delivery',
    ): array {
        $subtotal = round(array_reduce(
            $items,
            static fn (float $carry, array $item): float => $carry + (float) $item['line_total'],
            0.0,
        ), 2);

        $deliveryFee = $this->resolveDeliveryFee($subtotal, $fulfillmentType);
        $grandTotal = round($subtotal + $deliveryFee, 2);

        return [
            'subtotal' => $subtotal,
            'discount_amount' => 0.0,
            'delivery_fee' => $deliveryFee,
            'grand_total' => $grandTotal,
        ];
    }

    public function resolveDeliveryFee(float $orderAmount, string $fulfillmentType = 'delivery'): float
    {
        if ($fulfillmentType === 'pickup') {
            return 0.0;
        }

        $baseFee = (float) Setting::getValue('default_delivery_fee', '0');
        $freeAbove = (float) Setting::getValue('free_delivery_above', '0');

        if ($freeAbove > 0 && $orderAmount >= $freeAbove) {
            return 0.0;
        }

        return round(max(0.0, $baseFee), 2);
    }
}
