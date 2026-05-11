<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'admin.dashboard.view', 'name' => 'View admin dashboard'],
            ['slug' => 'admin.products.manage', 'name' => 'Manage products'],
            ['slug' => 'admin.categories.manage', 'name' => 'Manage categories'],
            ['slug' => 'admin.orders.manage', 'name' => 'Manage orders'],
            ['slug' => 'admin.users.manage', 'name' => 'Manage users'],
            ['slug' => 'admin.support.manage', 'name' => 'Manage support chats'],
            ['slug' => 'admin.analytics.view', 'name' => 'View analytics'],
            ['slug' => 'admin.reports.export', 'name' => 'Export reports'],
        ];

        foreach ($permissions as $perm) {
            Permission::query()->updateOrCreate(
                ['slug' => $perm['slug']],
                ['name' => $perm['name'], 'description' => $perm['name']]
            );
        }

        $adminRole = Role::query()->where('slug', Role::ADMIN)->first();
        if ($adminRole) {
            $adminRole->permissions()->sync(Permission::query()->pluck('id'));
        }

        $supportRole = Role::query()->where('slug', Role::SUPPORT)->first();
        if ($supportRole) {
            $supportRole->permissions()->sync(Permission::query()->whereIn('slug', [
                'admin.support.manage',
                'admin.dashboard.view',
            ])->pluck('id'));
        }

        $consultRole = Role::query()->where('slug', Role::CONSULTANT)->first();
        if ($consultRole) {
            $consultRole->permissions()->sync(Permission::query()->whereIn('slug', [
                'admin.analytics.view',
            ])->pluck('id'));
        }
    }
}

