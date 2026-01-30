<?php

namespace Database\Seeders;

use App\Models\Domaine;
use Illuminate\Database\Seeder;

class DomaineSeeder extends Seeder
{
    public function run(): void
    {
        $domaines = [
            'Informatique',
            'Réseaux',
            'Télécommunications',
            'Marketing',
            'Comptabilité',
        ];

        foreach ($domaines as $nom) {
            Domaine::create([
                'nom' => $nom,
                'statut' => true,
            ]);
        }
    }
}
