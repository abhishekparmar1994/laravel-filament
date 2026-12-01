<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerAddress>
 */
class CustomerAddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'label' => 'Home',
            'recipient_name' => fake()->name(),
            'mobile' => (string) fake()->numerify('98########'),
            'address_line' => fake()->streetAddress(),
            'landmark' => 'Near Circle',
            'area_id' => null,
            'pincode' => '380058',
            'is_default' => true,
        ];
    }
}
