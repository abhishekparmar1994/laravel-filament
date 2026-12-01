<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CashSettlement;
use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DeliveryArea;
use App\Models\DeliveryBoy;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Models\Setting;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Orchestrates transactional order placement, status transitions, driver delivery, COD settlement, and cancellations.
 */
class OrderWorkflowService
{
    /**
     * Allowed state machine transitions.
     *
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_TRANSITIONS = [
        Order::STATUS_PENDING => [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING, Order::STATUS_CANCELLED],
        Order::STATUS_CONFIRMED => [Order::STATUS_PREPARING, Order::STATUS_OUT_FOR_DELIVERY, Order::STATUS_CANCELLED],
        Order::STATUS_PREPARING => [Order::STATUS_OUT_FOR_DELIVERY, Order::STATUS_CANCELLED],
        Order::STATUS_OUT_FOR_DELIVERY => [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED],
        Order::STATUS_DELIVERED => [],
        Order::STATUS_CANCELLED => [],
    ];

    public function __construct(
        private readonly InventoryService $inventory,
        private readonly OrderPricingService $pricing,
        private readonly RazorpayService $razorpay,
        private readonly NotificationDispatcher $notifications,
    ) {}

    /**
     * Place an order atomically with server-side pricing, stock reservation, and optional coupon redemption.
     *
     * @param  array{
     *   items: array<int, array{product_id: int, weight_option_id: int, quantity: int}>,
     *   delivery_date: string,
     *   delivery_slot_id?: int|null,
     *   fulfillment_type?: string,
     *   payment_method: string,
     *   address_id?: int|null,
     *   delivery_area_id?: int|null,
     *   coupon_code?: string|null,
     *   customer_notes?: string|null
     * }  $payload
     */
    public function placeOrder(Customer $customer, array $payload): Order
    {
        if ($customer->isBlocked()) {
            throw new DomainException('Your account is currently blocked from placing orders.');
        }

        $fulfillmentType = $payload['fulfillment_type'] ?? 'delivery';

        if ($fulfillmentType === 'pickup' && Setting::getValue('enable_self_pickup', '0') !== '1') {
            throw new DomainException('Self-pickup is currently disabled.');
        }

        $paymentMethod = $payload['payment_method'];

        if ($paymentMethod === 'cod' && Setting::getValue('cod_enabled', '1') !== '1') {
            throw new DomainException('Cash on Delivery is currently disabled.');
        }

        if ($paymentMethod !== 'cod' && Setting::getValue('online_payment_enabled', '1') !== '1') {
            throw new DomainException('Online payment is currently disabled.');
        }

        $slot = $this->resolveActiveSlot($payload['delivery_slot_id'] ?? null, (string) $payload['delivery_date']);
        [$area, $addressSnapshot] = $this->resolveDeliveryLocation($customer, $fulfillmentType, $payload);
        $resolvedItems = $this->resolveItems($payload['items']);

        $totals = $this->pricing->calculateTotals(
            items: $resolvedItems,
            customer: $customer,
            area: $area,
            couponCode: $payload['coupon_code'] ?? null,
            fulfillmentType: $fulfillmentType,
        );

        $order = DB::transaction(function () use ($customer, $payload, $fulfillmentType, $paymentMethod, $slot, $area, $addressSnapshot, $resolvedItems, $totals): Order {
            $isCod = $paymentMethod === 'cod';
            $initialStatus = ($isCod && Setting::getValue('auto_confirm_cod', '1') === '1')
                ? Order::STATUS_CONFIRMED
                : Order::STATUS_PENDING;

            $timeline = [$initialStatus.'_at' => now()->toDateTimeString()];

            $defaultDriverId = ($fulfillmentType === 'delivery' && $area?->assignedDeliveryBoy?->isAvailableForDispatch())
                ? $area->assigned_delivery_boy_id
                : null;

            $order = Order::query()->create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $customer->id,
                'delivery_area_id' => $area?->id,
                'delivery_boy_id' => $defaultDriverId,
                'delivery_slot_id' => $slot->id,
                'coupon_id' => $totals['coupon']?->id,
                'delivery_date' => $payload['delivery_date'],
                'delivery_slot' => $slot->label,
                'fulfillment_type' => $fulfillmentType,
                'status' => $initialStatus,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'cod_collected' => false,
                'subtotal' => $totals['subtotal'],
                'coupon_code' => $totals['coupon']?->code,
                'discount_amount' => $totals['discount_amount'],
                'delivery_fee' => $totals['delivery_fee'],
                'grand_total' => $totals['grand_total'],
                'delivery_address_snapshot' => $addressSnapshot,
                'customer_notes' => $payload['customer_notes'] ?? null,
                'timeline' => $timeline,
                'payment_expires_at' => $isCod ? null : now()->addMinutes(15),
            ]);

            foreach ($resolvedItems as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'weight_option_id' => $item['weight_option_id'],
                    'product_name_snapshot' => $item['product_name'],
                    'product_local_name_snapshot' => $item['product_local_name'],
                    'weight_label' => $item['weight_label'],
                    'weight_in_kg' => $item['weight_in_kg'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            $this->inventory->reserveForOrder($order, $resolvedItems);

            if ($totals['coupon'] instanceof Coupon && $totals['discount_amount'] > 0) {
                CouponRedemption::query()->create([
                    'coupon_id' => $totals['coupon']->id,
                    'customer_id' => $customer->id,
                    'order_id' => $order->id,
                    'discount_amount' => $totals['discount_amount'],
                ]);
            }

            return $order;
        });

        $this->notifications->sendToCustomer(
            customer: $customer,
            event: 'order.placed',
            title: "Order {$order->order_number} Placed",
            body: "Your order for {$order->delivery_slot} is {$order->status}.",
            order: $order,
        );

        return $order->load(['items', 'deliveryArea', 'deliveryBoy']);
    }

    /**
     * Enforce state machine transition and append timestamped timeline event.
     */
    public function transitionStatus(Order $order, string $toStatus, ?string $note = null): Order
    {
        $allowed = self::ALLOWED_TRANSITIONS[$order->status] ?? [];

        if (! in_array($toStatus, $allowed, true)) {
            throw new DomainException("Cannot transition order {$order->order_number} from {$order->status} to {$toStatus}.");
        }

        $timeline = is_array($order->timeline) ? $order->timeline : [];
        $timeline["{$toStatus}_at"] = now()->toDateTimeString();

        $updates = [
            'status' => $toStatus,
            'timeline' => $timeline,
        ];

        if ($note !== null) {
            $updates['admin_notes'] = trim(($order->admin_notes ? $order->admin_notes."\n" : '').$note);
        }

        $order->forceFill($updates)->save();

        if ($order->customer instanceof Customer) {
            $this->notifications->sendToCustomer(
                customer: $order->customer,
                event: "order.{$toStatus}",
                title: "Order {$order->order_number} Update",
                body: 'Order status is now '.str_replace('_', ' ', $toStatus).'.',
                order: $order,
            );
        }

        return $order->refresh();
    }

    /**
     * Assign a delivery boy to an active order and notify them.
     */
    public function assignDeliveryBoy(Order $order, DeliveryBoy $driver): Order
    {
        if (! $driver->is_active) {
            throw new DomainException('Selected delivery boy is inactive.');
        }

        $order->forceFill(['delivery_boy_id' => $driver->id])->save();

        $this->notifications->sendToDriver(
            driver: $driver,
            event: 'order.assigned',
            title: "New Delivery {$order->order_number}",
            body: "Assigned for {$order->delivery_date->toDateString()} ({$order->delivery_slot}).",
            order: $order,
        );

        return $order->refresh();
    }

    /**
     * Complete delivery by the assigned driver, recording COD collection and daily settlement totals.
     */
    public function markDeliveredByDriver(
        Order $order,
        DeliveryBoy $driver,
        bool $codCollected = false,
        ?float $collectedAmount = null,
    ): Order {
        if ((int) $order->delivery_boy_id !== (int) $driver->id) {
            throw new DomainException('You are not assigned to this order.');
        }

        if ($order->status !== Order::STATUS_OUT_FOR_DELIVERY) {
            throw new DomainException('Order must be out for delivery before marking delivered.');
        }

        return DB::transaction(function () use ($order, $driver, $codCollected, $collectedAmount): Order {
            $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->payment_method === 'cod') {
                if (! $codCollected) {
                    throw new DomainException('COD collection confirmation is required for Cash on Delivery orders.');
                }

                $expected = (float) $lockedOrder->grand_total;
                $actual = $collectedAmount ?? $expected;

                if (abs($actual - $expected) > 0.01) {
                    throw new DomainException("Collected COD amount (₹{$actual}) must match order total (₹{$expected}).");
                }

                $lockedOrder->forceFill([
                    'cod_collected' => true,
                    'payment_status' => 'paid',
                ])->save();

                $settlementDate = $lockedOrder->delivery_date->toDateString();
                $settlement = CashSettlement::query()
                    ->where('delivery_boy_id', $driver->id)
                    ->whereDate('date', $settlementDate)
                    ->lockForUpdate()
                    ->first();

                if (! $settlement instanceof CashSettlement) {
                    CashSettlement::query()->create([
                        'delivery_boy_id' => $driver->id,
                        'date' => $settlementDate,
                        'cod_collected_amount' => $actual,
                        'submitted_amount' => 0,
                        'status' => 'pending',
                    ]);
                } else {
                    $settlement->forceFill([
                        'cod_collected_amount' => round(((float) $settlement->cod_collected_amount) + $actual, 2),
                    ])->save();
                }
            } elseif ($lockedOrder->payment_status !== 'paid') {
                throw new DomainException('Online order payment has not been verified yet.');
            }

            return $this->transitionStatus($lockedOrder, Order::STATUS_DELIVERED);
        });
    }

    /**
     * Cancel a non-delivered order, restore reserved stock, and initiate Razorpay refund if paid online.
     */
    public function cancelOrder(Order $order, string $reason, bool $refundOnline = true): Order
    {
        if (in_array($order->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true)) {
            throw new DomainException("Order {$order->order_number} cannot be cancelled in its current state.");
        }

        $cancelled = DB::transaction(function () use ($order, $reason): Order {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $timeline = is_array($locked->timeline) ? $locked->timeline : [];
            $timeline['cancelled_at'] = now()->toDateTimeString();

            $locked->forceFill([
                'status' => Order::STATUS_CANCELLED,
                'cancellation_reason' => $reason,
                'timeline' => $timeline,
            ])->save();

            $this->inventory->releaseForOrder($locked, "Cancelled: {$reason}");

            return $locked->refresh();
        });

        if ($refundOnline && $cancelled->payment_method !== 'cod' && $cancelled->payment_status === 'paid') {
            $paidPayment = $cancelled->payments()->where('status', 'paid')->latest('id')->first();

            if ($paidPayment instanceof Payment) {
                $this->razorpay->refundPayment($paidPayment, $reason);
            }
        }

        if ($cancelled->customer instanceof Customer) {
            $this->notifications->sendToCustomer(
                customer: $cancelled->customer,
                event: 'order.cancelled',
                title: "Order {$cancelled->order_number} Cancelled",
                body: $reason,
                order: $cancelled,
            );
        }

        return $cancelled;
    }

    /**
     * Cancel abandoned unpaid online orders whose payment window has expired and release reserved stock.
     */
    public function expireUnpaidOnlineOrders(): int
    {
        $expiredOrders = Order::query()
            ->where('payment_method', '!=', 'cod')
            ->where('payment_status', '!=', 'paid')
            ->whereNotIn('status', [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED])
            ->whereNotNull('payment_expires_at')
            ->where('payment_expires_at', '<=', now())
            ->get();

        $count = 0;

        foreach ($expiredOrders as $order) {
            $this->cancelOrder($order, 'Payment timeout expired', refundOnline: false);
            $count++;
        }

        return $count;
    }

    private function resolveActiveSlot(?int $slotId, string $deliveryDate): DeliverySlot
    {
        $slot = $slotId !== null
            ? DeliverySlot::query()->where('id', $slotId)->where('is_active', true)->first()
            : DeliverySlot::query()->where('is_active', true)->orderBy('sort_order')->first();

        if (! $slot instanceof DeliverySlot) {
            throw new DomainException('Selected delivery slot is unavailable.');
        }

        if ($slot->max_orders !== null) {
            $currentSlotOrders = Order::query()
                ->where('delivery_slot_id', $slot->id)
                ->whereDate('delivery_date', $deliveryDate)
                ->where('status', '!=', Order::STATUS_CANCELLED)
                ->count();

            if ($currentSlotOrders >= $slot->max_orders) {
                throw new DomainException('Selected delivery slot is full for this date.');
            }
        }

        return $slot;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{0: ?DeliveryArea, 1: array<string, mixed>|null}
     */
    private function resolveDeliveryLocation(Customer $customer, string $fulfillmentType, array $payload): array
    {
        if ($fulfillmentType === 'pickup') {
            return [null, ['type' => 'pickup']];
        }

        $address = null;

        if (! empty($payload['address_id'])) {
            $address = CustomerAddress::query()
                ->where('customer_id', $customer->id)
                ->whereKey((int) $payload['address_id'])
                ->first();

            if (! $address instanceof CustomerAddress) {
                throw new DomainException('Selected delivery address was not found.');
            }
        }

        $areaId = $payload['delivery_area_id'] ?? $address?->area_id ?? $customer->area_id;
        $area = $areaId !== null
            ? DeliveryArea::query()->whereKey((int) $areaId)->where('is_active', true)->first()
            : null;

        if (! $area instanceof DeliveryArea) {
            throw new DomainException('Delivery is not available for the selected area.');
        }

        $snapshot = $address instanceof CustomerAddress
            ? [
                'label' => $address->label,
                'recipient_name' => $address->recipient_name ?? $customer->name,
                'mobile' => $address->mobile ?? $customer->mobile,
                'address_line' => $address->address_line,
                'landmark' => $address->landmark,
                'pincode' => $address->pincode,
                'area_name' => $area->name,
                'latitude' => $address->latitude,
                'longitude' => $address->longitude,
            ]
            : [
                'recipient_name' => $customer->name,
                'mobile' => $customer->mobile,
                'address_line' => $customer->address,
                'landmark' => $customer->landmark,
                'pincode' => $area->pincode,
                'area_name' => $area->name,
            ];

        return [$area, $snapshot];
    }

    /**
     * @param  array<int, array{product_id: int, weight_option_id: int, quantity: int}>  $rawItems
     * @return array<int, array{
     *   product_id: int,
     *   weight_option_id: int,
     *   product_name: string,
     *   product_local_name: ?string,
     *   weight_label: string,
     *   weight_in_kg: float,
     *   quantity: int,
     *   unit_price: float,
     *   line_total: float
     * }>
     */
    private function resolveItems(array $rawItems): array
    {
        if ($rawItems === []) {
            throw new DomainException('Order must contain at least one item.');
        }

        $resolved = [];

        foreach ($rawItems as $raw) {
            $product = Product::query()->whereKey((int) $raw['product_id'])->where('is_active', true)->first();
            $option = ProductWeightOption::query()
                ->whereKey((int) $raw['weight_option_id'])
                ->where('product_id', (int) $raw['product_id'])
                ->where('is_enabled', true)
                ->first();

            if (! $product instanceof Product || ! $option instanceof ProductWeightOption) {
                throw new DomainException('Selected product or weight option is unavailable.');
            }

            $quantity = max(1, (int) $raw['quantity']);
            $unitPrice = (float) $option->price;

            $resolved[] = [
                'product_id' => $product->id,
                'weight_option_id' => $option->id,
                'product_name' => $product->name_en,
                'product_local_name' => $product->name_local,
                'weight_label' => $option->weight_label,
                'weight_in_kg' => (float) $option->weight_in_kg,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => round($unitPrice * $quantity, 2),
            ];
        }

        return $resolved;
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }
}
