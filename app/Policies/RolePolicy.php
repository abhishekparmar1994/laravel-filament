<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use App\Policies\Concerns\ChecksResourcePermissions;
use App\Support\RoleHierarchy;
use Illuminate\Database\Eloquent\Model;

class RolePolicy
{
    use ChecksResourcePermissions {
        view as protected hasViewPermission;
        update as protected hasUpdatePermission;
        delete as protected hasDeletePermission;
    }

    protected function permissionPrefix(): string
    {
        return 'roles';
    }

    public function view(User $user, Model $model): bool
    {
        if ($model instanceof Role && ! RoleHierarchy::canManageRole($user, $model)) {
            return false;
        }

        return $this->hasViewPermission($user, $model);
    }

    public function update(User $user, Model $model): bool
    {
        if ($model instanceof Role && ! RoleHierarchy::canManageRole($user, $model)) {
            return false;
        }

        return $this->hasUpdatePermission($user, $model);
    }

    public function delete(User $user, Model $model): bool
    {
        // Keep the built-in super-admin role protected from accidental deletion.
        if ($model instanceof Role && ($model->slug === 'super-admin' || ! RoleHierarchy::canManageRole($user, $model))) {
            return false;
        }

        return $this->hasDeletePermission($user, $model);
    }
}
