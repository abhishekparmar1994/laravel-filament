<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('orders.view_any');
    }

    public function view(User $user, Order $order): bool
    {
        return $user->hasPermission('orders.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('orders.create');
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasPermission('orders.update');
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->hasPermission('orders.cancel') && $order->status !== Order::STATUS_DELIVERED;
    }

    public function delete(User $user, Order $order): bool
    {
        return false;
    }
}
