<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Setting;
use DomainException;
use Illuminate\Support\Collection;

/**
 * Calculates pincode serviceability, delivery fees, free-delivery thresholds, and coupon discounts.
 */
class OrderPricingService
{
    /**
     * Return active delivery areas serving the given pincode.
     *
     * @return Collection<int, DeliveryArea>
     */
    public function serviceableAreasForPincode(string $pincode): Collection
    {
        return DeliveryArea::query()
            ->where('pincode', trim($pincode))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Validate a coupon code against expiry, global/per-customer usage limits, and subtotal.
     *
     * @return array{coupon: Coupon, discount_amount: float}
     */
    public function validateCoupon(string $code, Customer $customer, float $subtotal): array
    {
        $normalized = strtoupper(trim($code));

        $coupon = Coupon::query()->where('code', $normalized)->first();

        if (! $coupon instanceof Coupon || ! $coupon->isCurrentlyValid()) {
            throw new DomainException('Coupon code is invalid or expired.');
        }

        if ($subtotal < (float) $coupon->min_order_amount) {
            throw new DomainException("Minimum order amount for {$coupon->code} is ₹{$coupon->min_order_amount}.");
        }

        if ($coupon->usage_limit !== null) {
            $usedCount = CouponRedemption::query()->where('coupon_id', $coupon->id)->count();
            if ($usedCount >= $coupon->usage_limit) {
                throw new DomainException('This coupon has reached its usage limit.');
            }
        }

        $customerUsedCount = CouponRedemption::query()
            ->where('coupon_id', $coupon->id)
            ->where('customer_id', $customer->id)
            ->count();

        if ($customerUsedCount >= $coupon->per_customer_limit) {
            throw new DomainException('You have already used this coupon the maximum number of times.');
        }

        $discount = $coupon->discount_type === 'percent'
            ? ($subtotal * ((float) $coupon->discount_value) / 100)
            : (float) $coupon->discount_value;

        if ($coupon->max_discount !== null) {
            $discount = min($discount, (float) $coupon->max_discount);
        }

        $discount = round(min($subtotal, max(0.0, $discount)), 2);

        return [
            'coupon' => $coupon,
            'discount_amount' => $discount,
        ];
    }

    /**
     * Compute authoritative order totals from server-side prices, area rules, and coupons.
     *
     * @param  array<int, array{line_total: float}>  $items
     * @return array{subtotal: float, discount_amount: float, delivery_fee: float, grand_total: float, coupon: ?Coupon}
     */
    public function calculateTotals(
        array $items,
        Customer $customer,
        ?DeliveryArea $area = null,
        ?string $couponCode = null,
        string $fulfillmentType = 'delivery',
    ): array {
        $subtotal = round(array_reduce(
            $items,
            static fn (float $carry, array $item): float => $carry + (float) $item['line_total'],
            0.0,
        ), 2);

        $coupon = null;
        $discountAmount = 0.0;

        if (is_string($couponCode) && trim($couponCode) !== '') {
            $validated = $this->validateCoupon($couponCode, $customer, $subtotal);
            $coupon = $validated['coupon'];
            $discountAmount = $validated['discount_amount'];
        }

        $netAfterDiscount = max(0.0, round($subtotal - $discountAmount, 2));
        $deliveryFee = $this->resolveDeliveryFee($netAfterDiscount, $area, $fulfillmentType);
        $grandTotal = round($netAfterDiscount + $deliveryFee, 2);

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'delivery_fee' => $deliveryFee,
            'grand_total' => $grandTotal,
            'coupon' => $coupon,
        ];
    }

    public function resolveDeliveryFee(float $orderAmountAfterDiscount, ?DeliveryArea $area, string $fulfillmentType = 'delivery'): float
    {
        if ($fulfillmentType === 'pickup') {
            return 0.0;
        }

        $baseFee = $area?->delivery_fee !== null
            ? (float) $area->delivery_fee
            : (float) Setting::getValue('default_delivery_fee', '0');

        $freeAbove = $area?->free_delivery_above !== null
            ? (float) $area->free_delivery_above
            : (float) Setting::getValue('free_delivery_above', '0');

        if ($freeAbove > 0 && $orderAmountAfterDiscount >= $freeAbove) {
            return 0.0;
        }

        return round(max(0.0, $baseFee), 2);
    }
}
