<?php

namespace App\Http\Controllers\Internaute;

use App\Models\Offre;
use App\Models\Niveau;
use App\Models\Candidature;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Liste des candidatures de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $niveauId = $request->niveau;

        $offres = Offre::with(['domaine', 'typeOffre', 'niveaux'])
            ->when($niveauId, function ($query, $niveauId) {
                $query->whereHas('niveaux', function ($q) use ($niveauId) {
                    $q->where('niveaux.id', $niveauId);
                });
            })
            ->latest()
            ->paginate(5);

        return view('internaute.dashboard', [
            'offres' => $offres,
            'niveaux' => Niveau::all(),
        ]);
    }

    /**
     * cx Enregistrer une candidature (depuis le modal "Postuler")
     */
    public function store(Request $request)
    {
        $request->validate([
            'offre_id' => 'required|exists:offres,id',
            'disponibilite' => 'nullable|string|max:255',
            'duree_stage' => 'nullable|integer|min:1',
            'date_debut_souhaitee' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
        ]);

        // Empêcher une double candidature
        if (
            Candidature::where('user_id', Auth::id())
            ->where('offre_id', $request->offre_id)
            ->exists()
        )
        {
            return back()->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        Candidature::create([
            'user_id' => Auth::id(),
            'offre_id' => $request->offre_id,
            'disponibilite' => $request->disponibilite,
            'duree_stage' => $request->duree_stage,
            'date_debut_souhaitee' => $request->date_debut_souhaitee,
            'description' => $request->description,

            //  Gestion du workflow
            'status' => 'en_cours',
            'step' => 1,
            'is_completed' => false,
        ]);

        return redirect()
            ->route('internaute.candidature.index')
            ->with('success', 'Votre candidature a été envoyée avec succès.');
    }

    public function show(Offre $offre)
    {
        return view('internaute.offre-details', compact('offre'));
    }
}
