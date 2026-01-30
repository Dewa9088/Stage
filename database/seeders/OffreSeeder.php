<?php

namespace Database\Seeders;

use App\Models\Offre;
use App\Models\User;
use App\Models\Domaine;
use App\Models\TypeOffre;
use App\Models\Niveau;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OffreSeeder extends Seeder
{
    public function run(): void
    {
        // Vérifications préalables
        if (
            Domaine::count() === 0 ||
            TypeOffre::count() === 0 ||
            Niveau::count() === 0 ||
            User::count() === 0
        ) {
            throw new \Exception(
                "Seeders requis manquants (domaines, types, niveaux, users)"
            );
        }

        // Données variables
        $lieux = ['Yaoundé', 'Douala', 'Garoua', 'Bafoussam', 'Maroua'];
        $typesStage = ['Présentiel', 'Télétravail', 'Hybride'];
        $durees = ['2 mois', '3 mois', '4 mois', '6 mois'];

        // Création de 20 offres
        for ($i = 1; $i <= 20; $i++) {

            $dateDebut = now()->addDays(rand(5, 30));
            $dateFin   = (clone $dateDebut)->addMonths(rand(2, 6));

            $offre = Offre::create([
                'titre'         => "Stage Développement Web #{$i}",
                'reference'     => 'STG-' . strtoupper(Str::random(6)),
                'description'   => "Offre de stage numéro {$i} en développement web et informatique.",
                'date_debut'    => $dateDebut,
                'date_fin'      => $dateFin,
                'date_limite'   => now()->addDays(rand(3, 15)),
                'nbre_places'   => rand(1, 10),
                'duree'         => $durees[array_rand($durees)],
                'lieu'          => $lieux[array_rand($lieux)],
                'type_stage'    => $typesStage[array_rand($typesStage)],
                'remuneration'  => rand(30000, 150000),
                'status'        => 'en cours',
                'is_active'     => true,
                'domaine_id'    => Domaine::inRandomOrder()->first()->id,
                'type_offre_id' => TypeOffre::inRandomOrder()->first()->id,
                'user_id'       => User::inRandomOrder()->first()->id,
            ]);

            // 🔁 Relation MANY TO MANY avec niveaux (1 à 3 niveaux)
            $offre->niveaux()->sync(
                Niveau::inRandomOrder()
                    ->take(rand(1, 3))
                    ->pluck('id')
            );
        }

        $this->command->info('✅ 20 offres générées avec succès.');
    }
}
