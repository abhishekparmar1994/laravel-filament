<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DeliverySlot;
use Illuminate\Database\Seeder;

class DeliverySlotSeeder extends Seeder
{
    /**
     * Seed default morning and optional evening delivery slots.
     */
    public function run(): void
    {
        DeliverySlot::query()->updateOrCreate(
            ['name' => 'Morning Slot'],
            [
                'label' => '8:00 AM - 12:00 PM',
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'cutoff_time' => '07:00:00',
                'max_orders' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
        );

        DeliverySlot::query()->firstOrCreate(
            ['name' => 'Evening Slot'],
            [
                'label' => '5:00 PM - 8:00 PM',
                'start_time' => '17:00:00',
                'end_time' => '20:00:00',
                'cutoff_time' => '16:00:00',
                'max_orders' => null,
                'is_active' => false,
                'sort_order' => 2,
            ],
        );
    }
}
