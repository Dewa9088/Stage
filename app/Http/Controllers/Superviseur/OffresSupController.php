<?php

namespace App\Http\Controllers\Superviseur;

use App\Http\Controllers\Controller;
use App\Http\Requests\Internaute\OffreFormRequest;
use App\Models\Offre;
use App\Models\Niveau;
use App\Models\Domaine;
use App\Models\TypeOffre;
use Illuminate\Support\Str;

class OffresSupController extends Controller
{
    public function index()
    {
        $offres = Offre::where('user_id', auth()->id())
            ->with(['domaine', 'typeOffre', 'niveaux'])
            ->latest()
            ->paginate(10);

        return view('responsable.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('responsable.offres.create', [
            'domaines' => Domaine::all(),
            'types'    => TypeOffre::all(),
            'niveaux'  => Niveau::all(),
        ]);
    }

    public function store(OffreFormRequest $request)
    {
        $data = $request->validated();

        $data['reference']  = 'STG-' . strtoupper(Str::random(6));
        $data['user_id']    = auth()->id();
        $data['status']     = 'en cours';
        $data['is_active']  = true;
        $data['is_publier'] = false;

        $offre = Offre::create($data);
        $offre->niveaux()->sync($request->niveaux);

        return redirect()
            ->route('responsable.responsable-offres.index')
            ->with('success', 'Offre créée avec succès');
    }

    public function show(Offre $offre)
    {
        $this->authorizeOffre($offre);

        return view('responsable.offres.show', compact('offre'));
    }

    public function edit(Offre $offre)
    {
        $this->authorizeOffre($offre);

        return view('responsable.offres.edit', [
            'offre'    => $offre,
            'domaines' => Domaine::all(),
            'types'    => TypeOffre::all(),
            'niveaux'  => Niveau::all(),
        ]);
    }

    public function update(OffreFormRequest $request, Offre $offre)
    {
        $this->authorizeOffre($offre);

        $offre->update(array_merge(
            $request->validated(),
            ['updated_by' => auth()->id()]
        ));

        $offre->niveaux()->sync($request->niveaux);

        return redirect()
            ->route('responsable.responsable-offres.index')
            ->with('success', 'Offre mise à jour avec succès');
    }

    public function destroy(Offre $offre)
    {
        $this->authorizeOffre($offre);

        $offre->delete();

        return back()->with('success', 'Offre supprimée');
    }

    /** Publier une offre */
    /** Publier une offre */
    public function publier(Offre $offre)
    {
        $this->authorizeOffre($offre);

        $offre->update([
            'status'     => 'publiée',
            'is_publier' => true,
            'is_active'  => true,
        ]);

        return back()->with('success', 'Offre publiée avec succès');
    }

    /** Dépublier une offre */
    public function depublier(Offre $offre)
    {
        $this->authorizeOffre($offre);

        $offre->update([
            'status'     => 'en cours',
            'is_publier' => false,
            'is_active'  => false,
        ]);

        return back()->with('success', 'Offre dépubliée avec succès');
    }

    private function authorizeOffre(Offre $offre): void
    {
        abort_if($offre->user_id !== auth()->id(), 403, 'Action non autorisée');
    }
}
