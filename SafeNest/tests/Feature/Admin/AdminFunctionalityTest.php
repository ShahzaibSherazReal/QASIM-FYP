<?php

namespace Tests\Feature\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard_when_permission_is_assigned(): void
    {
        $adminRole = Role::query()->create([
            'slug' => Role::ADMIN,
            'name' => 'Admin',
        ]);
        $permission = Permission::query()->create([
            'slug' => 'admin.dashboard.view',
            'name' => 'View admin dashboard',
        ]);
        $adminRole->permissions()->attach($permission->id);

        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        $customerRole = Role::query()->create([
            'slug' => Role::CUSTOMER,
            'name' => 'Customer',
        ]);
        $user = User::factory()->create([
            'role_id' => $customerRole->id,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
