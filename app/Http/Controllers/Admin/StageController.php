<?php

namespace App\Http\Controllers\Admin;

use App\Models\Offre;
use App\Models\Stage;
use App\Models\Encadreur;
use App\Models\Stagiaire;
use App\Models\Candidature;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SatgeFormRequest;

class StageController extends Controller
{
    public function index()
    {
        return view('admin.stages.stage', [
            'stages' => Stage::with(['stagiaire.user', 'offre'])
                ->latest()
                ->paginate(10),

            'stagiaires' => Stagiaire::with('user')->get(),
        ]);
    }

    public function store(SatgeFormRequest $request)
    {
        // Validation déjà faite par SatgeFormRequest

        $stagiaire = Stagiaire::with('user')->findOrFail($request->stagiaire_id);

        // empêcher 2 stages actifs
        $stageActif = Stage::where('stagiaire_id', $stagiaire->id)
            ->where('statut_stage', 'en_cours')
            ->exists();

        if ($stageActif) {
            return back()->withErrors([
                'stagiaire_id' => 'Ce stagiaire a déjà un stage en cours'
            ]);
        }

        // candidature acceptée du user
        $candidature = Candidature::where('user_id', $stagiaire->user_id)
            ->where('is_completed', true)
            ->latest()
            ->first();

        if (!$candidature) {
            return back()->withErrors([
                'stagiaire_id' => "Ce stagiaire n'a aucune candidature acceptée"
            ]);
        }

        $t = Stage::create([
            'stagiaire_id' => $stagiaire->id,
            'offre_id'     => $candidature->offre_id,
            'entreprise'   => $request->entreprise,
            'theme_stage'  => $request->theme_stage,
            'date_debut'   => $request->date_debut,
            'date_fin'     => $request->date_fin,
            'annee'        => $request->annee,
            'statut_stage' => 'en_cours',
        ]);

        return redirect()
            ->route('admin.stage.index')
            ->with('success', 'Stage créé avec succès');
    }

    public function show(Stage $stage)
    {
        $stage->load([
            'stagiaire.user',
            'stagiaire.encadreurs.user', // ✅ encadreurs via stagiaire
            'offre.typeOffre',
            'offre.domaine',
        ]);

        return view('admin.stages.show', compact('stage'));
    }

    public function edit(Stage $stage)
    {
        return view('admin.stages.edit', [
            'stage'      => $stage,
            'stagiaires' => Stagiaire::with('user')->get(),
        ]);
    }

    public function update(SatgeFormRequest $request, Stage $stage)
    {
        $data = $request->validated();

        // 🔐 Logique métier
        if ($data['statut_stage'] !== 'termine') {
            $data['note_finale'] = null;
        }

        $stage->update($data);

        return redirect()
            ->route('admin.stage.index')
            ->with('success', 'Stage modifié avec succès');
    }



    public function destroy(Stage $stage)
    {
        $stage->delete();

        return back()->with('success', 'Stage supprimé');
    }
}
