<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductWeightOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductWeightOption>
 */
class ProductWeightOptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'weight_label' => '500g',
            'weight_in_kg' => 0.500,
            'price' => 25.00,
            'is_custom_price' => false,
            'is_enabled' => true,
        ];
    }
}
