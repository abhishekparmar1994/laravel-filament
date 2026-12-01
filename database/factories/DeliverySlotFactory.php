<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\DeliverySlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeliverySlot>
 */
class DeliverySlotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Morning Slot',
            'label' => '8:00 AM - 12:00 PM',
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'cutoff_time' => '07:00:00',
            'max_orders' => null,
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
