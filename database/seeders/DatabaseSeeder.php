<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\OffreSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DomaineSeeder::class,
            TypeOffreSeeder::class,
            NiveauSeeder::class,
            OffreSeeder::class, // TOUJOURS EN DERNIER
        ]);

    }
}
