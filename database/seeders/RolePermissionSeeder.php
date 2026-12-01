<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Support\DashboardCache;
use App\Support\PermissionCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed default roles, permissions, settings, and assign Super Admin to the first user if none exists.
     */
    public function run(): void
    {
        $permissionDefinitions = [
            ['name' => 'Access Admin Panel', 'slug' => 'panel.access', 'group' => 'panel'],

            ['name' => 'View Users', 'slug' => 'users.view_any', 'group' => 'users'],
            ['name' => 'View User Details', 'slug' => 'users.view', 'group' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'group' => 'users'],
            ['name' => 'Update Users', 'slug' => 'users.update', 'group' => 'users'],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'group' => 'users'],
            ['name' => 'Impersonate Users', 'slug' => 'users.impersonate', 'group' => 'users'],

            ['name' => 'View Roles', 'slug' => 'roles.view_any', 'group' => 'roles'],
            ['name' => 'View Role Details', 'slug' => 'roles.view', 'group' => 'roles'],
            ['name' => 'Create Roles', 'slug' => 'roles.create', 'group' => 'roles'],
            ['name' => 'Update Roles', 'slug' => 'roles.update', 'group' => 'roles'],
            ['name' => 'Delete Roles', 'slug' => 'roles.delete', 'group' => 'roles'],

            ['name' => 'View Permissions', 'slug' => 'permissions.view_any', 'group' => 'permissions'],
            ['name' => 'View Permission Details', 'slug' => 'permissions.view', 'group' => 'permissions'],
            ['name' => 'Create Permissions', 'slug' => 'permissions.create', 'group' => 'permissions'],
            ['name' => 'Update Permissions', 'slug' => 'permissions.update', 'group' => 'permissions'],
            ['name' => 'Delete Permissions', 'slug' => 'permissions.delete', 'group' => 'permissions'],

            ['name' => 'View Categories', 'slug' => 'categories.view_any', 'group' => 'catalogue'],
            ['name' => 'Manage Categories', 'slug' => 'categories.manage', 'group' => 'catalogue'],

            ['name' => 'View Products', 'slug' => 'products.view_any', 'group' => 'catalogue'],
            ['name' => 'View Product Details', 'slug' => 'products.view', 'group' => 'catalogue'],
            ['name' => 'Create Products', 'slug' => 'products.create', 'group' => 'catalogue'],
            ['name' => 'Update Products', 'slug' => 'products.update', 'group' => 'catalogue'],
            ['name' => 'Delete Products', 'slug' => 'products.delete', 'group' => 'catalogue'],
            ['name' => 'Update Daily Prices', 'slug' => 'daily_prices.update', 'group' => 'catalogue'],
            ['name' => 'View Stock', 'slug' => 'stock.view', 'group' => 'catalogue'],
            ['name' => 'Update Stock', 'slug' => 'stock.update', 'group' => 'catalogue'],

            ['name' => 'View Orders', 'slug' => 'orders.view_any', 'group' => 'operations'],
            ['name' => 'View Order Details', 'slug' => 'orders.view', 'group' => 'operations'],
            ['name' => 'Create Orders', 'slug' => 'orders.create', 'group' => 'operations'],
            ['name' => 'Update Orders', 'slug' => 'orders.update', 'group' => 'operations'],
            ['name' => 'Cancel Orders', 'slug' => 'orders.cancel', 'group' => 'operations'],
            ['name' => 'Print Orders', 'slug' => 'orders.print', 'group' => 'operations'],

            ['name' => 'View Customers', 'slug' => 'customers.view_any', 'group' => 'customers'],
            ['name' => 'View Customer Details', 'slug' => 'customers.view', 'group' => 'customers'],
            ['name' => 'Block Customers', 'slug' => 'customers.block', 'group' => 'customers'],

            ['name' => 'View Delivery Boys', 'slug' => 'delivery_boys.view_any', 'group' => 'operations'],
            ['name' => 'Manage Delivery Boys', 'slug' => 'delivery_boys.manage', 'group' => 'operations'],
            ['name' => 'Manage Delivery Areas', 'slug' => 'delivery_areas.manage', 'group' => 'operations'],
            ['name' => 'Manage Delivery Slots', 'slug' => 'delivery_slots.manage', 'group' => 'operations'],
            ['name' => 'Manage Coupons', 'slug' => 'coupons.manage', 'group' => 'growth'],
            ['name' => 'Verify Cash Settlements', 'slug' => 'cash_settlements.verify', 'group' => 'operations'],
            ['name' => 'View Sales Reports', 'slug' => 'reports.view', 'group' => 'reports'],

            ['name' => 'View Activity Logs', 'slug' => 'activity_logs.view_any', 'group' => 'system'],
            ['name' => 'View Activity Log Details', 'slug' => 'activity_logs.view', 'group' => 'system'],
            ['name' => 'Manage Settings', 'slug' => 'settings.manage', 'group' => 'system'],
            ['name' => 'Manage Queue Jobs', 'slug' => 'system.jobs', 'group' => 'system'],
            ['name' => 'View System Health & Logs', 'slug' => 'system.logs', 'group' => 'system'],
        ];

        $permissionsBySlug = collect($permissionDefinitions)
            ->mapWithKeys(function (array $definition): array {
                $permission = Permission::query()->updateOrCreate(
                    ['slug' => $definition['slug']],
                    ['name' => $definition['name'], 'group' => $definition['group']],
                );

                return [$definition['slug'] => $permission->id];
            });

        $superAdmin = Role::query()->updateOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Admin', 'description' => 'Full unrestricted access to all resources and settings.'],
        );
        $superAdmin->permissions()->sync($permissionsBySlug->values()->all());

        $admin = Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Manage store operations, users, catalogue, orders, drivers, and reports.'],
        );
        $admin->permissions()->sync([
            $permissionsBySlug['panel.access'],
            $permissionsBySlug['categories.view_any'],
            $permissionsBySlug['categories.manage'],
            $permissionsBySlug['products.view_any'],
            $permissionsBySlug['products.view'],
            $permissionsBySlug['products.create'],
            $permissionsBySlug['products.update'],
            $permissionsBySlug['daily_prices.update'],
            $permissionsBySlug['stock.view'],
            $permissionsBySlug['stock.update'],
            $permissionsBySlug['orders.view_any'],
            $permissionsBySlug['orders.view'],
            $permissionsBySlug['orders.create'],
            $permissionsBySlug['orders.update'],
            $permissionsBySlug['orders.cancel'],
            $permissionsBySlug['orders.print'],
            $permissionsBySlug['customers.view_any'],
            $permissionsBySlug['customers.view'],
            $permissionsBySlug['customers.block'],
            $permissionsBySlug['delivery_boys.view_any'],
            $permissionsBySlug['delivery_boys.manage'],
            $permissionsBySlug['delivery_areas.manage'],
            $permissionsBySlug['delivery_slots.manage'],
            $permissionsBySlug['coupons.manage'],
            $permissionsBySlug['cash_settlements.verify'],
            $permissionsBySlug['reports.view'],
        ]);

        $customer = Role::query()->updateOrCreate(
            ['slug' => 'customer'],
            ['name' => 'Customer', 'description' => 'Customer app shopper account scoped strictly to own orders (no admin panel access).'],
        );
        $customer->permissions()->sync([
            $permissionsBySlug['orders.create'],
            $permissionsBySlug['orders.view'],
            $permissionsBySlug['orders.cancel'],
        ]);

        $deliveryman = Role::query()->updateOrCreate(
            ['slug' => 'deliveryman'],
            ['name' => 'Deliveryman', 'description' => 'Delivery partner permissions for viewing assigned orders, updating status, and COD delivery.'],
        );
        $deliveryman->permissions()->sync([
            $permissionsBySlug['orders.view_any'],
            $permissionsBySlug['orders.view'],
            $permissionsBySlug['orders.update'],
            $permissionsBySlug['delivery_boys.view_any'],
        ]);

        // Migrate any existing panel users on deprecated roles to Admin, then remove old roles.
        $deprecatedRoles = Role::query()
            ->whereIn('slug', ['viewer', 'manager', 'staff'])
            ->get();

        foreach ($deprecatedRoles as $deprecatedRole) {
            foreach ($deprecatedRole->users as $assignedUser) {
                $hasRemainingRole = $assignedUser->roles()
                    ->whereNotIn('slug', ['viewer', 'manager', 'staff'])
                    ->exists();

                if (! $hasRemainingRole) {
                    $assignedUser->roles()->syncWithoutDetaching([$admin->id]);
                }
            }

            $deprecatedRole->users()->detach();
            $deprecatedRole->permissions()->detach();
            $deprecatedRole->delete();
        }

        $hasSuperAdmin = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'super-admin'))
            ->exists();

        if (! $hasSuperAdmin) {
            User::query()->oldest('id')->first()?->roles()->syncWithoutDetaching([$superAdmin->id]);
        }

        $this->seedOperationalSettings();

        if (Schema::hasTable('delivery_slots')) {
            $this->call(DeliverySlotSeeder::class);
        }

        PermissionCache::flush();
        DashboardCache::flush();
    }

    private function seedOperationalSettings(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $defaults = [
            ['key' => 'site_name', 'value' => 'Balaji Enterprise', 'group' => 'general', 'type' => 'string'],
            ['key' => 'site_tagline', 'value' => 'Fresh Vegetables Delivered Every Morning', 'group' => 'general', 'type' => 'string'],
            ['key' => 'support_email', 'value' => 'support@balajienterprise.com', 'group' => 'general', 'type' => 'string'],
            ['key' => 'support_phone', 'value' => '9876543210', 'group' => 'general', 'type' => 'string'],
            ['key' => 'whatsapp_number', 'value' => '9876543210', 'group' => 'general', 'type' => 'string'],
            ['key' => 'business_logo', 'value' => '', 'group' => 'general', 'type' => 'string'],
            ['key' => 'maintenance_banner', 'value' => '', 'group' => 'system', 'type' => 'string'],
            ['key' => 'registration_enabled', 'value' => '0', 'group' => 'auth', 'type' => 'boolean'],
            ['key' => 'order_cutoff_time', 'value' => '07:00 AM', 'group' => 'delivery', 'type' => 'string'],
            ['key' => 'default_delivery_slot', 'value' => '8:00 AM - 12:00 PM', 'group' => 'delivery', 'type' => 'string'],
            ['key' => 'default_delivery_fee', 'value' => '0', 'group' => 'delivery', 'type' => 'decimal'],
            ['key' => 'free_delivery_above', 'value' => '0', 'group' => 'delivery', 'type' => 'decimal'],
            ['key' => 'enable_self_pickup', 'value' => '0', 'group' => 'delivery', 'type' => 'boolean'],
            ['key' => 'cod_enabled', 'value' => '1', 'group' => 'payment', 'type' => 'boolean'],
            ['key' => 'online_payment_enabled', 'value' => '1', 'group' => 'payment', 'type' => 'boolean'],
            ['key' => 'auto_confirm_cod', 'value' => '1', 'group' => 'orders', 'type' => 'boolean'],
            ['key' => 'auto_confirm_online', 'value' => '1', 'group' => 'orders', 'type' => 'boolean'],
        ];

        foreach ($defaults as $default) {
            if (! Setting::query()->where('key', $default['key'])->exists()) {
                Setting::setValue($default['key'], $default['value'], $default['group'], $default['type']);
            }
        }
    }
}
