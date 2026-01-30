<?php

namespace App\Http\Controllers\Admin;

use App\Models\TypeOffre;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TypeOffreFormRequest;

class TypeController extends Controller
{
  /*   public function __construct()
    {
        $this->middleware('auth');
    } */

    /**
     * Liste des types d'offres
     */
    public function index()
    {
        return view('admin.types.index', [
            'types' => TypeOffre::latest()->paginate(8),
        ]);
    }

    /**
     * Enregistrer un type
     */
    public function store(TypeOffreFormRequest $request)
    {
        TypeOffre::create($request->validated());

        return redirect()
            ->route('admin.type.index')
            ->with('success', "Type d'offre créé avec succès !");
    }

    /**
     * Mettre à jour un type
     */
    public function update(TypeOffreFormRequest $request, TypeOffre $type)
    {
        $type->update($request->validated());

        return redirect()
            ->route('admin.type.index')
            ->with('success', "Type d'offre modifié avec succès !");
    }

    /**
     * Supprimer un type
     */
    public function destroy(TypeOffre $type)
    {
        $type->delete();

        return redirect()
            ->route('admin.type.index')
            ->with('success', "Type d'offre supprimé avec succès !");
    }
}
