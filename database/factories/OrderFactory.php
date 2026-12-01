<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'customer_id' => Customer::factory(),
            'delivery_date' => now()->toDateString(),
            'delivery_slot' => '8:00 AM - 12:00 PM',
            'fulfillment_type' => 'delivery',
            'status' => Order::STATUS_CONFIRMED,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'cod_collected' => false,
            'subtotal' => 100.00,
            'discount_amount' => 0.00,
            'delivery_fee' => 0.00,
            'grand_total' => 100.00,
            'timeline' => ['confirmed_at' => now()->toDateTimeString()],
        ];
    }
}
