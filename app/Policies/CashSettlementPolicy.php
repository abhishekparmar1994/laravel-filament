<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CashSettlement;
use App\Models\User;

class CashSettlementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('cash_settlements.verify');
    }

    public function view(User $user, CashSettlement $cashSettlement): bool
    {
        return $user->hasPermission('cash_settlements.verify');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, CashSettlement $cashSettlement): bool
    {
        return $user->hasPermission('cash_settlements.verify');
    }

    public function delete(User $user, CashSettlement $cashSettlement): bool
    {
        return false;
    }
}
