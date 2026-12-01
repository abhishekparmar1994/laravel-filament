<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\DeliveryBoy;
use App\Models\User;

class DeliveryBoyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('delivery_boys.view_any') || $user->hasPermission('delivery_boys.manage');
    }

    public function view(User $user, DeliveryBoy $deliveryBoy): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('delivery_boys.manage');
    }

    public function update(User $user, DeliveryBoy $deliveryBoy): bool
    {
        return $user->hasPermission('delivery_boys.manage');
    }

    public function delete(User $user, DeliveryBoy $deliveryBoy): bool
    {
        return $user->hasPermission('delivery_boys.manage');
    }
}
