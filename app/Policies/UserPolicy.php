<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\ChecksResourcePermissions;
use App\Support\RoleHierarchy;
use Illuminate\Database\Eloquent\Model;

class UserPolicy
{
    use ChecksResourcePermissions {
        view as protected hasViewPermission;
        update as protected hasUpdatePermission;
        delete as protected hasDeletePermission;
    }

    protected function permissionPrefix(): string
    {
        return 'users';
    }

    public function view(User $user, Model $model): bool
    {
        if ($model instanceof User && ! RoleHierarchy::canManageUser($user, $model)) {
            return false;
        }

        return $this->hasViewPermission($user, $model);
    }

    public function update(User $user, Model $model): bool
    {
        if ($model instanceof User && ! RoleHierarchy::canManageUser($user, $model)) {
            return false;
        }

        return $this->hasUpdatePermission($user, $model);
    }

    public function delete(User $user, Model $model): bool
    {
        // Prevent authenticated administrators from accidentally deleting their own account or higher/peer roles.
        if ($user->is($model) || ($model instanceof User && ! RoleHierarchy::canManageUser($user, $model))) {
            return false;
        }

        return $this->hasDeletePermission($user, $model);
    }

    public function restore(User $user, Model $model): bool
    {
        if ($model instanceof User && ! RoleHierarchy::canManageUser($user, $model)) {
            return false;
        }

        return $this->hasDeletePermission($user, $model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        if ($user->is($model) || ($model instanceof User && ! RoleHierarchy::canManageUser($user, $model))) {
            return false;
        }

        return $this->hasDeletePermission($user, $model);
    }
}
