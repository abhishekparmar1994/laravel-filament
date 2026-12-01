<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\DeliveryArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeliveryArea>
 */
class DeliveryAreaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->streetName(),
            'city' => 'Ahmedabad',
            'pincode' => (string) fake()->numerify('3800##'),
            'assigned_delivery_boy_id' => null,
            'delivery_fee' => null,
            'free_delivery_above' => null,
            'is_active' => true,
        ];
    }
}
