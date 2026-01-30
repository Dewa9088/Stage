<?php

namespace Database\Seeders;

use App\Models\TypeOffre;
use Illuminate\Database\Seeder;

class TypeOffreSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Stage',
            'Emploi',
            'Alternance',
            'Freelance',
        ];

        foreach ($types as $nom) {
            TypeOffre::create([
                'nom' => $nom,
            ]);
        }
    }
}
