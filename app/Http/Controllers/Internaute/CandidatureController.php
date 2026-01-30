<?php

namespace App\Http\Controllers\Internaute;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CandidatureFormRequest;
use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;
use App\Models\Offre;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CandidatureController extends Controller
{
    /**
     * Afficher la candidature de l'utilisateur
     */
    public function index()
    {
        $userId = Auth::id();

        // Toutes les candidatures de l'utilisateur
        $candidatures = Candidature::with(['offre', 'user.profile'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        // Candidature en cours (la plus récente non complétée)
        $candidatureCourante = $candidatures->firstWhere('is_completed', false);

        return view('internaute.candidature', [
            'candidatureCourante' => $candidatureCourante,
            'candidatures' => $candidatures,
        ]);
    }

    /**
     * 📝 Créer une candidature
     */
    public function store(CandidatureFormRequest $request)
    {
        $offre = Offre::findOrFail($request->offre_id);

        //  Vérifications AVANT création
        if ($offre->is_active == 0) {
            return back()->withErrors("Cette offre n'est plus active.");
        }

        if ($offre->status !== 'en cours') {
            return back()->withErrors("Cette offre est fermée.");
        }

        if ($offre->nbre_places <= 0) {
            $offre->update(['status' => 'ferme']);
            return back()->withErrors("Il n'y a plus de places disponibles.");
        }

        if ($offre->date_limite && now()->gt($offre->date_limite)) {
            $offre->update(['status' => 'ferme']);
            return back()->withErrors("La date limite de candidature est dépassée.");
        }

        DB::transaction(function () use ($request, $offre) {

            // Création de la candidature (TON CODE)
            Candidature::create([
                'user_id' => Auth::id(),
                'offre_id' => $request->offre_id,
                'disponibilite' => $request->disponibilite,
                'duree_stage' => $request->duree_stage,
                'date_debut_souhaitee' => $request->date_debut_souhaitee,
                'status' => 'en cours',
                'step' => 5,
                'is_completed' => false,
            ]);

            // Décrémenter les places
            $offre->decrement('nbre_places');

            // 🔒 Fermer l’offre si plus de place
            if ($offre->nbre_places <= 0) {
                $offre->update([
                    'status' => 'ferme',
                    'is_active' => 0
                ]);
            }
        });

        return redirect()
            ->route('internaute.candidature.index')
            ->with('success', 'Candidature créée avec succès.');
    }

    public function validateCandidature(Candidature $candidature)
    {
        // 🔐 Sécurité : vérifier le propriétaire
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        //  Déjà validée
        if ($candidature->is_completed) {
            return back()->with('error', 'Cette candidature est déjà soumise.');
        }

        // ✅ Validation
        $candidature->update([
            'is_completed' => true,
            'status'       => 'en_cours',
            'step'         => 5,
        ]);

        return redirect()
            ->route('internaute.candidature.index')
            ->with('success', 'Votre candidature a été soumise avec succès.');
    }
}
