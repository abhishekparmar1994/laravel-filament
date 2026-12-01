<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\DeliveryArea;
use App\Models\User;

class DeliveryAreaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('delivery_areas.manage');
    }

    public function view(User $user, DeliveryArea $deliveryArea): bool
    {
        return $user->hasPermission('delivery_areas.manage');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('delivery_areas.manage');
    }

    public function update(User $user, DeliveryArea $deliveryArea): bool
    {
        return $user->hasPermission('delivery_areas.manage');
    }

    public function delete(User $user, DeliveryArea $deliveryArea): bool
    {
        return $user->hasPermission('delivery_areas.manage');
    }
}
