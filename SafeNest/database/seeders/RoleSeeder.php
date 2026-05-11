<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['slug' => Role::ADMIN, 'name' => 'Admin', 'description' => 'Full platform access'],
            ['slug' => Role::CUSTOMER, 'name' => 'Customer', 'description' => 'Shop, orders, and account'],
            ['slug' => Role::SUPPORT, 'name' => 'Support Staff', 'description' => 'Tickets, chats, order assistance'],
            ['slug' => Role::CONSULTANT, 'name' => 'Security Consultant', 'description' => 'Risk insights and AI kit recommendations'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name'], 'description' => $role['description']]
            );
        }
    }
}
