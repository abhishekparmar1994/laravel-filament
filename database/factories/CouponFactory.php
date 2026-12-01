<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(Str::random(8)),
            'title' => 'Fresh Morning Offer',
            'discount_type' => 'flat',
            'discount_value' => 25.00,
            'max_discount' => null,
            'min_order_amount' => 150.00,
            'usage_limit' => 100,
            'per_customer_limit' => 2,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }
}
