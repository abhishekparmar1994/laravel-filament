<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Role;
use App\Models\User;

/**
 * Defines parent-child visibility and management rules across system roles.
 */
class RoleHierarchy
{
    public const ROLE_SUPER_ADMIN = 'super-admin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_CUSTOMER = 'customer';

    public const ROLE_DELIVERYMAN = 'deliveryman';

    /**
     * Child role slugs managed by the Admin role.
     *
     * @var array<int, string>
     */
    public const ADMIN_CHILD_ROLES = [
        self::ROLE_CUSTOMER,
        self::ROLE_DELIVERYMAN,
    ];

    /**
     * Parent role slugs hidden from non-super-admin managers.
     *
     * @var array<int, string>
     */
    public const PRIVILEGED_ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_ADMIN,
    ];

    /**
     * Return visible role slugs for the actor, or null when unrestricted (Super Admin).
     *
     * @return array<int, string>|null
     */
    public static function visibleRoleSlugsFor(?User $actor): ?array
    {
        if (! $actor instanceof User) {
            return [];
        }

        if ($actor->hasRole(self::ROLE_SUPER_ADMIN)) {
            return null;
        }

        if ($actor->hasRole(self::ROLE_ADMIN)) {
            return self::ADMIN_CHILD_ROLES;
        }

        return [];
    }

    public static function canManageRole(?User $actor, Role $role): bool
    {
        $visible = self::visibleRoleSlugsFor($actor);

        if ($visible === null) {
            return true;
        }

        return in_array($role->slug, $visible, true);
    }

    public static function canManageUser(?User $actor, User $target): bool
    {
        $visible = self::visibleRoleSlugsFor($actor);

        if ($visible === null) {
            return true;
        }

        if ($visible === []) {
            return false;
        }

        $targetSlugs = $target->roles()->pluck('slug')->all();

        if (array_intersect($targetSlugs, self::PRIVILEGED_ROLES) !== []) {
            return false;
        }

        return array_intersect($targetSlugs, $visible) !== [];
    }
}
