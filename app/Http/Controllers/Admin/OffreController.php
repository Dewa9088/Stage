<?php

namespace App\Http\Controllers\Admin;

use App\Models\Offre;
use App\Models\Niveau;
use App\Models\Domaine;
use App\Models\TypeOffre;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OfreFormRequest;

class OffreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Liste + filtrage
     */
    public function index(Request $request)
    {
        $offres = Offre::with(['domaine', 'typeOffre', 'niveaux'])

            // Filtre niveau (relation many-to-many)
            ->when($request->niveau, function ($q) use ($request) {
                $q->whereHas('niveaux', function ($q2) use ($request) {
                    $q2->where('niveau_id', $request->niveau);
                });
            })

            // Filtre domaine
            ->when(
                $request->domaine,
                fn($q) => $q->where('domaine_id', $request->domaine)
            )

            // Filtre type d’offre
            ->when(
                $request->type,
                fn($q) => $q->where('type_offre_id', $request->type)
            )

            // Filtre status (en cours / publiée / suspendue)
            ->when(
                $request->status,
                fn($q) => $q->where('status', $request->status)
            )

            // ⭐ Filtre is_publier (0 ou 1)
            ->when(
                $request->is_publier !== null && $request->is_publier !== '',
                fn($q) => $q->where('is_publier', $request->is_publier)
            )

            ->latest()
            ->paginate(10)
            ->withQueryString(); // ⭐ garde les filtres à la pagination

        return view('admin.offres.index', [
            'offres'   => $offres,
            'niveaux'  => Niveau::all(),
            'domaines' => Domaine::all(),
            'types'    => TypeOffre::all(),
        ]);
    }


    /**
     * Formulaire création
     */
    public function create()
    {
        return view('admin.offres.create', [
            'niveaux' => Niveau::all(),
            'domaines' => Domaine::all(),
            'types' => TypeOffre::all(),
        ]);
    }

    /**
     * Enregistrement d'une offre
     */
    public function store(OfreFormRequest $request)
    {
        // Récupération des données validées
        $data = $request->validated();

        //  Champs automatiques / système
        $data['reference'] = 'STG-' . strtoupper(Str::random(6));
        $data['user_id'] = auth()->id();
        $data['status'] = $data['status'] ?? 'en cours';
        $data['is_active'] = true;

        // Création de l'offre
        $offre = Offre::create($data);

        // Relation MANY TO MANY (niveaux)
        if ($request->has('niveaux')) {
            $offre->niveaux()->sync($request->niveaux);
        }

        // Redirection
        return redirect()
            ->route('admin.offre.index')
            ->with('success', 'Offre créée avec succès');
    }


    /**
     * Détails
     */
    public function show(Offre $offre)
    {
        $offre->load(['domaine', 'typeOffre', 'niveaux']);
        return view('admin.offres.show', compact('offre'));
    }

    public function edit(Offre $offre)
    {
        $offre->load(['domaine', 'typeOffre', 'niveaux']);
        return view('admin.offres.update', [
            'offre' => $offre,
            'niveaux' => Niveau::all(),
            'domaines' => Domaine::all(),
            'types' => TypeOffre::all(),
        ]);
    }

    /**
     *  Mise à jour
     */
    public function update(OfreFormRequest $request, Offre $offre)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        $offre->update($data);
        $offre->niveaux()->sync($request->niveaux);

        return redirect()
            ->route('admin.offres.index')
            ->with('success', 'Offre modifiée avec succès');
    }

    /**
     *  Suppression
     */
    public function destroy(Offre $offre)
    {
        $offre->delete();
        return back()->with('success', 'Offre supprimée');
    }

    /**
     *  Publication
     */
    public function publish(Offre $offre)
    {
        $offre->update([
            'status' => 'publiée',
            'is_active' => true,
        ]);

        return back()->with('success', 'Offre publiée avec succès');
    }

    /**
     *  Suspension
     */
    public function suspend(Offre $offre)
    {
        $offre->update([
            'status' => 'suspendue',
            'is_active' => false,
        ]);

        return back()->with('success', 'Offre suspendue avec succès');
    }
}
