<?php

namespace App\Http\Controllers\Superviseur;

use App\Models\Encadreur;
use App\Models\Stagiaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EncadreurStagiaireController extends Controller
{
    /**
     * Liste des stagiaires suivis par l'encadreur connecté
     */
    public function index()
    {
        $encadreur = Encadreur::where('user_id', auth()->id())->firstOrFail();

        $stagiaires = $encadreur->stagiaires()
            ->with('user.profile')
            ->latest()
            ->get();

        return view('responsable.stagiaires.index', compact('stagiaires'));
    }

    /**
     * Détails d’un stagiaire (profil + rapports)
     */
    public function show($id)
    {
        $encadreur = Encadreur::where('user_id', auth()->id())->firstOrFail();

        $stagiaire = $encadreur->stagiaires()
            ->with([
                'user.profile',
                'rapports'
            ])
            ->where('stagiaires.id', $id)
            ->firstOrFail();

        return view('responsable.stagiaires.show', compact('stagiaire'));
    }
}
