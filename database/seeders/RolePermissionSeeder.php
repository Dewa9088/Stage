<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $admin     = Role::firstOrCreate(['name' => 'admin']);
        $encadreur = Role::firstOrCreate(['name' => 'encadreur']);
        $user      = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions
        $admin->syncPermissions($permissions);
        $encadreur->syncPermissions(['view posts', 'create posts', 'edit posts']);
        $user->syncPermissions(['view posts']);
    }
}
