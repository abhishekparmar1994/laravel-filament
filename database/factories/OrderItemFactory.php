<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'product_name_snapshot' => 'Tomato Hybrid',
            'product_local_name_snapshot' => 'ટામેટા / टमाटर',
            'weight_label' => '500g',
            'weight_in_kg' => 0.500,
            'quantity' => 1,
            'unit_price' => 20.00,
            'line_total' => 20.00,
        ];
    }
}
