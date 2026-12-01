<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\DeliverySlot;
use App\Models\User;

class DeliverySlotPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('delivery_slots.manage');
    }

    public function view(User $user, DeliverySlot $deliverySlot): bool
    {
        return $user->hasPermission('delivery_slots.manage');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('delivery_slots.manage');
    }

    public function update(User $user, DeliverySlot $deliverySlot): bool
    {
        return $user->hasPermission('delivery_slots.manage');
    }

    public function delete(User $user, DeliverySlot $deliverySlot): bool
    {
        return $user->hasPermission('delivery_slots.manage');
    }
}
