<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Step 1: Create permissions
        $permissions = [
            'manage user',
            'manage order',
            'manage blogs',
            'manage reports',
            'settings'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // 🔹 Step 2: Create roles
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $executive = Role::firstOrCreate(['name' => 'Executive', 'guard_name' => 'web']);

        // 🔹 Step 3: Assign permissions

        // ✅ Admin → ALL permissions
        $admin->syncPermissions($permissions);

        // ✅ Manager → limited permissions
        $manager->syncPermissions([
            'manage user',
            'manage order'
        ]);

        // ✅ Executive → limited permissions
        $executive->syncPermissions([
            'manage blogs',
            'manage reports'
        ]);
    }
}