<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageAppearance;
use App\Filament\Pages\ManageSessions;
use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Filament\Resources\Permissions\Pages\CreatePermission;
use App\Filament\Resources\Permissions\Pages\EditPermission;
use App\Filament\Resources\Permissions\Pages\ListPermissions;
use App\Filament\Resources\Permissions\PermissionResource;
use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\Order;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\ImpersonationManager;
use App\Support\RoleHierarchy;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolePermissionSeeder;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    private function createSuperAdmin(): User
    {
        $this->seed(RolePermissionSeeder::class);

        $superAdminRole = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create();
        $admin->roles()->attach($superAdminRole);

        return $admin;
    }

    public function test_seeder_creates_default_roles_and_permissions(): void
    {
        $firstUser = User::factory()->create();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);

        $this->assertDatabaseHas('roles', ['slug' => 'super-admin']);
        $this->assertDatabaseHas('roles', ['slug' => 'admin']);
        $this->assertDatabaseHas('roles', ['slug' => 'customer']);
        $this->assertDatabaseHas('roles', ['slug' => 'deliveryman']);
        $this->assertDatabaseMissing('roles', ['slug' => 'viewer']);
        $this->assertDatabaseHas('permissions', ['slug' => 'users.view_any']);
        $this->assertTrue($firstUser->fresh()->hasRole('super-admin'));
    }

    public function test_super_admin_can_crud_roles_with_permissions(): void
    {
        $admin = $this->createSuperAdmin();
        $permission = Permission::where('slug', 'users.view_any')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(ListRoles::class)
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee('View Users');

        Livewire::test(CreateRole::class)
            ->fillForm([
                'name' => 'Support Agent',
                'slug' => 'support-agent',
                'description' => 'Handles customer support inquiries.',
                'permissions' => [$permission->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $role = Role::where('slug', 'support-agent')->firstOrFail();
        $this->assertTrue($role->permissions()->where('slug', 'users.view_any')->exists());

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->fillForm(['name' => 'Support Lead'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Support Lead', $role->fresh()->name);

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertModelMissing($role);
    }

    public function test_super_admin_can_crud_permissions(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin);

        Livewire::test(ListPermissions::class)
            ->assertOk()
            ->assertSee('Super Admin');

        Livewire::test(CreatePermission::class)
            ->fillForm([
                'name' => 'Export Reports',
                'slug' => 'reports.export',
                'group' => 'reports',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $permission = Permission::where('slug', 'reports.export')->firstOrFail();

        Livewire::test(EditPermission::class, ['record' => $permission->getRouteKey()])
            ->fillForm(['name' => 'Download Reports'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Download Reports', $permission->fresh()->name);

        Livewire::test(EditPermission::class, ['record' => $permission->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertModelMissing($permission);
    }

    public function test_restricted_panel_and_mobile_roles_enforce_policies(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $viewUsersRole = Role::query()->create([
            'name' => 'Read Only',
            'slug' => 'read-only',
            'description' => 'Read-only test role',
        ]);
        $viewUsersRole->permissions()->sync(
            Permission::query()->whereIn('slug', ['panel.access', 'users.view_any', 'users.view'])->pluck('id')->all(),
        );

        $restrictedUser = User::factory()->create();
        $restrictedUser->roles()->attach($viewUsersRole);

        $this->actingAs($restrictedUser);

        Livewire::test(ListUsers::class)->assertOk();
        Livewire::test(CreateUser::class)->assertForbidden();
        Livewire::test(ListRoles::class)->assertForbidden();
        Livewire::test(ListPermissions::class)->assertForbidden();
    }

    public function test_safety_guards_prevent_self_and_super_admin_role_deletion(): void
    {
        $admin = $this->createSuperAdmin();
        $superAdminRole = Role::where('slug', 'super-admin')->firstOrFail();
        $guest = User::factory()->create();
        $panel = Filament::getPanel('admin');

        $this->assertFalse($admin->can('delete', $admin));
        $this->assertFalse($admin->can('delete', $superAdminRole));
        $this->assertTrue($admin->canAccessPanel($panel));
        $this->assertFalse($guest->canAccessPanel($panel));
    }

    public function test_role_hierarchy_and_seeded_users_enforce_parent_child_visibility(): void
    {
        $this->seed(DatabaseSeeder::class);

        $superAdmin = User::where('email', 'superadmin@balajienterprise.com')->firstOrFail();
        $storeAdmin = User::where('email', 'storeadmin@balajienterprise.com')->firstOrFail();
        $customerUser = User::where('email', 'customer@balajienterprise.com')->firstOrFail();
        $deliverymanUser = User::where('email', 'deliveryman@balajienterprise.com')->firstOrFail();

        // Super Admin is parent of all roles & users
        $this->actingAs($superAdmin);
        Livewire::test(ListRoles::class)
            ->assertOk()
            ->assertSee('Super Admin')
            ->assertSee('Admin')
            ->assertSee('Customer')
            ->assertSee('Deliveryman');

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertActionVisible('import')
            ->assertActionVisible('export')
            ->assertTableActionVisible('impersonate', $customerUser)
            ->assertSee($storeAdmin->email)
            ->assertSee($customerUser->email)
            ->assertSee($deliverymanUser->email);

        $this->assertTrue(ImpersonationManager::canImpersonate($superAdmin, $customerUser));
        $this->assertTrue(UserResource::shouldRegisterNavigation());
        $this->assertTrue(RoleResource::shouldRegisterNavigation());
        $this->assertTrue(PermissionResource::shouldRegisterNavigation());
        $this->assertTrue(ActivityLogResource::shouldRegisterNavigation());
        $this->assertTrue(ManageAppearance::canAccess());
        $this->assertTrue(ManageSessions::canAccess());

        // Admin manages operations/catalogue/customers/drivers, NOT User Management, System, or Preferences menus
        $this->actingAs($storeAdmin);
        $this->assertFalse(UserResource::shouldRegisterNavigation());
        $this->assertFalse(RoleResource::shouldRegisterNavigation());
        $this->assertFalse(PermissionResource::shouldRegisterNavigation());
        $this->assertFalse(ActivityLogResource::shouldRegisterNavigation());
        $this->assertFalse(ManageAppearance::canAccess());
        $this->assertFalse(ManageSessions::canAccess());

        Livewire::test(ListUsers::class)->assertForbidden();
        Livewire::test(ListRoles::class)->assertForbidden();
        Livewire::test(ListPermissions::class)->assertForbidden();
        Livewire::test(ListActivityLogs::class)->assertForbidden();

        $this->assertFalse(ImpersonationManager::canImpersonate($storeAdmin, $customerUser));
        $this->assertTrue(RoleHierarchy::canManageUser($storeAdmin, $customerUser));
        $this->assertTrue(RoleHierarchy::canManageUser($storeAdmin, $deliverymanUser));
        $this->assertFalse(RoleHierarchy::canManageUser($storeAdmin, $superAdmin));
        $this->assertTrue($storeAdmin->can('viewAny', Order::class));
    }
}
