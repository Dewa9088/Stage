<?php

namespace App\Http\Controllers\Admin;

use App\Models\Domaine;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DomaineFormRequest;

class DomaineController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
   

    public function index()
    {
        return view('admin.domaines.index', [
            'domaines' => Domaine::orderBy('id', 'desc')->get()
        ]);
    }

    public function store(DomaineFormRequest $request)
    {
        Domaine::create($request->validated());

        return redirect()
            ->route('admin.domaine.index')
            ->with('success', 'Enregistré avec succès !');
    }

    public function update(DomaineFormRequest $request, Domaine $domaine)
    {
        $domaine->update($request->validated());

        return redirect()
            ->route('admin.domaine.index')
            ->with('success', 'Domaine modifié avec succès !');
    }

    public function destroy(Domaine $domaine)
    {
        $domaine->delete();

        return redirect()
            ->route('admin.domaine.index')
            ->with('success', 'Domaine supprimé avec succès !');
    }
}
