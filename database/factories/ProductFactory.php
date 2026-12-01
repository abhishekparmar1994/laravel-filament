<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));
        $price = fake()->randomFloat(2, 20, 180);

        return [
            'category_id' => Category::factory(),
            'name_en' => $name,
            'name_local' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'short_description' => fake()->sentence(),
            'freshness_note' => 'Farm fresh hand-picked daily',
            'unit' => 'kg',
            'base_price_per_kg' => $price,
            'yesterday_price_per_kg' => $price,
            'opening_stock' => 50.00,
            'current_stock' => 50.00,
            'low_stock_threshold' => 10.00,
            'allow_out_of_stock_order' => false,
            'is_active' => true,
            'is_featured' => false,
        ];
    }
}
