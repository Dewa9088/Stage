<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StagiaireFormRequest;
use App\Models\Stagiaire;
use App\Models\Encadreur;
use App\Models\User;

class StagiaireController extends Controller
{
    public function index()
    {
        return view('admin.satagiaires.index', [
            // stagiaires + encadreurs liés
            'satagiaires' => Stagiaire::with('user.profile', 'encadreurs.user')
                ->latest()
                ->paginate(8),

            // users ayant le rôle stagiaire
            'users' => User::role('stagiaires')->get(),

            // CORRECTION : vrais encadreurs (table encadreurs)
            'encadreurs' => Encadreur::with('user')
                ->whereHas('user', fn ($q) => $q->role('encadreur'))
                ->get(),
        ]);
    }

    public function store(StagiaireFormRequest $request)
    {
        $stagiaire = Stagiaire::create([
            'user_id'      => $request->user_id,
            'niveau_etude' => $request->niveau_etude,
            'specialite'   => $request->specialite,
            'statut_stage' => $request->statut_stage,
        ]);

        // MANY TO MANY (pivot encadreur_stagiaire)
        if ($request->filled('encadreurs')) {
            $stagiaire->encadreurs()->sync($request->encadreurs);
        }

        return redirect()
            ->route('admin.stagiaire.index')
            ->with('success', 'Stagiaire créé avec succès');
    }

    public function show(Stagiaire $stagiaire)
    {
        $stagiaire->load('user.profile', 'encadreurs.user.profile');

        return view('admin.satagiaires.show', compact('stagiaire'));
    }

    public function update(StagiaireFormRequest $request, Stagiaire $stagiaire)
    {
        $stagiaire->update([
            'niveau_etude' => $request->niveau_etude,
            'specialite'   => $request->specialite,
            'statut_stage' => $request->statut_stage,
        ]);

        // sync encadreurs (vide si aucun)
        $stagiaire->encadreurs()->sync($request->encadreurs ?? []);

        return redirect()
            ->route('admin.stagiaire.index')
            ->with('success', 'Stagiaire mis à jour avec succès');
    }

    public function destroy(Stagiaire $stagiaire)
    {
        $stagiaire->delete();

        return redirect()
            ->route('admin.stagiaire.index')
            ->with('success', 'Stagiaire supprimé');
    }
}
