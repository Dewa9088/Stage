<?php

namespace App\Http\Controllers\Superviseur;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\Rapport;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $encadreur = $user->encadreur;

        if (!$encadreur) {
            abort(403, 'Aucun encadreur associé à ce compte.');
        }

        // IDs des stagiaires suivis
        $stagiaireIds = $encadreur
            ->stagiaires()
            ->pluck('stagiaires.id');

        // Comptes
        $stagiairesCount = $stagiaireIds->count();

        $rapportsCorrigesCount = Rapport::whereIn('stagiaire_id', $stagiaireIds)
            ->where('statut', 'corrige')
            ->count();

        $rapportsNonCorrigesCount = Rapport::whereIn('stagiaire_id', $stagiaireIds)
            ->where('statut', 'soumis')
            ->count();

        $offresCount = Offre::where('user_id', $user->id)->count();

        // Listes (pour modals ou tableaux)
        $rapCorrigers = Rapport::whereIn('stagiaire_id', $stagiaireIds)
            ->where('statut', 'corrige')
            ->with('stagiaire.user')
            ->get();

        $rapNonCorrigers = Rapport::whereIn('stagiaire_id', $stagiaireIds)
            ->where('statut', 'soumis')
            ->with('stagiaire.user')
            ->limit(5)
            ->get();

        return view('responsable.dashboard', compact(
            'stagiairesCount',
            'rapportsCorrigesCount',
            'rapportsNonCorrigesCount',
            'offresCount',
            'rapCorrigers',
            'rapNonCorrigers',
        ));
    }
}
