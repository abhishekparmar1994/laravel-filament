<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'mobile' => (string) fake()->unique()->numerify('98########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->streetAddress(),
            'landmark' => 'Near Main Road',
            'area_id' => null,
            'status' => 'active',
            'token_version' => 1,
        ];
    }
}
