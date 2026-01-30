<?php

namespace Database\Seeders;

use App\Models\Niveau;
use Illuminate\Database\Seeder;

class NiveauSeeder extends Seeder
{
    public function run(): void
    {
        $niveaux = [
            'BEP',
            'CAP',
            'BTS',
            'Licence',
            'Master',
            'Doctorat',
        ];

        foreach ($niveaux as $nom) {
            Niveau::create([
                'nom' => $nom,
                'statut' => true,
            ]);
        }
    }
}
