<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
       // Rôles & permissions d'abord
        $this->call(RolePermissionSeeder::class);

        // Utilisateur admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@stages.com'],
            [
                'name' => 'Administrateur',
                'password' => bcrypt('password'),
            ]
        );

        // Assigner le rôle admin
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
