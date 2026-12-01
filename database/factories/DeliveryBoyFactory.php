<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\DeliveryBoy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<DeliveryBoy>
 */
class DeliveryBoyFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'mobile' => (string) fake()->unique()->numerify('98########'),
            'password' => static::$password ??= Hash::make('password'),
            'vehicle_type' => 'Two-Wheeler',
            'vehicle_number' => 'GJ-01-AB-'.fake()->numerify('####'),
            'assigned_area_ids' => [],
            'is_active' => true,
            'status' => 'active',
            'token_version' => 1,
        ];
    }
}
