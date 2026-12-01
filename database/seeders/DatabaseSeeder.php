<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Support\DashboardCache;
use App\Support\PermissionCache;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with roles and one account per role.
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $roleAccounts = [
            [
                'email' => 'test@example.com',
                'name' => 'Test User',
                'mobile' => null,
                'role' => 'super-admin',
            ],
            [
                'email' => 'superadmin@balajienterprise.com',
                'name' => 'Balaji Super Admin',
                'mobile' => '9800000001',
                'role' => 'super-admin',
            ],
            [
                'email' => 'storeadmin@balajienterprise.com',
                'name' => 'Balaji Store Admin',
                'mobile' => '9800000002',
                'role' => 'admin',
            ],
            [
                'email' => 'customer@balajienterprise.com',
                'name' => 'Ramesh Customer',
                'mobile' => '9800000003',
                'role' => 'customer',
            ],
            [
                'email' => 'deliveryman@balajienterprise.com',
                'name' => 'Mahesh Deliveryman',
                'mobile' => '9800000004',
                'role' => 'deliveryman',
            ],
        ];

        $rolesBySlug = Role::query()->pluck('id', 'slug');

        foreach ($roleAccounts as $account) {
            $existing = User::withTrashed()
                ->where(function ($query) use ($account): void {
                    $query->where('email', $account['email']);

                    if ($account['mobile'] !== null) {
                        $query->orWhere('mobile', $account['mobile']);
                    }
                })
                ->first();

            if ($existing instanceof User) {
                if (! $existing->trashed() && ($roleId = $rolesBySlug[$account['role']] ?? null) !== null) {
                    $existing->roles()->syncWithoutDetaching([$roleId]);
                }

                continue;
            }

            $user = User::query()->create([
                'name' => $account['name'],
                'email' => $account['email'],
                'mobile' => $account['mobile'],
                'password' => 'password',
                'is_active' => true,
            ]);

            $roleId = $rolesBySlug[$account['role']] ?? null;

            if ($roleId !== null) {
                $user->roles()->syncWithoutDetaching([$roleId]);
            }
        }

        PermissionCache::flush();
        DashboardCache::flush();
    }
}
