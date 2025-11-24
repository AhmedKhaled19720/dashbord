<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Users permissions
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            // Roles permissions
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',

            // Permissions permissions
            'permissions.view',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',

            // Master Data permissions
            'master-data.view',
            'master-data.create',
            'master-data.edit',
            'master-data.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Create roles
        $superAdminRole = Role::updateOrCreate(
            ['name' => 'super_admin', 'guard_name' => 'web'],
            ['name' => 'super_admin', 'guard_name' => 'web']
        );
        $adminRole = Role::updateOrCreate(
            ['name' => 'admin', 'guard_name' => 'web'],
            ['name' => 'admin', 'guard_name' => 'web']
        );

        // Assign all permissions to super_admin
        $superAdminRole->syncPermissions(Permission::all());

        // Admin can only view (no create, edit, delete permissions)
        $adminRole->syncPermissions([
            'users.view',
            'roles.view',
            'permissions.view',
            'master-data.view',
        ]);
    }
}

