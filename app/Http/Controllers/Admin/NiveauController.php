<?php

namespace App\Http\Controllers\Admin;

use App\Models\Niveau;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NiveauFormRequest;

class NiveauController extends Controller
{
  /*   public function __construct()
    {
        $this->middleware('auth');
    } */

    public function index()
    {
        return view('admin.niveaux.index', [
            'niveaux' => Niveau::orderBy('id', 'desc')->paginate(8),
            'niveau' => new Niveau()
        ]);
    }

    public function store(NiveauFormRequest $request)
    {
        Niveau::create($request->validated());
        return to_route('admin.niveau.index')
            ->with('success', 'Niveau ajouté avec succès !');
    }

    public function update(NiveauFormRequest $request, Niveau $niveau)
    {
        $niveau->update($request->validated());
        return to_route('admin.niveau.index')
            ->with('success', 'Niveau modifié avec succès !');
    }

    public function destroy(Niveau $niveau)
    {
        $niveau->delete();
        return to_route('admin.niveau.index')
            ->with('success', 'Niveau supprimé avec succès !');
    }
}


