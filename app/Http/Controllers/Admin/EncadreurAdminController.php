<?php

namespace App\Http\Controllers\Admin;

use App\Models\Encadreur;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\EncadreurFormRequest;
use App\Models\User;

class EncadreurAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {

        return view('admin.encadreurs.index', [
            'encadreurs' => Encadreur::orderBy('id', 'desc')->paginate(8),
            'users' => User::all()
        ]);
    }

    private function extractData(EncadreurFormRequest $request, Encadreur $encadreur): array
    {
        $data = $request->validated();

        /** @var UploadedFile|null */
        $image = $request->validated('photo');
        if ($image === null || $image->getError()) {
            return $data;
        }

        if ($encadreur->photo) {
            Storage::disk('public')->delete($encadreur->photo);
        }

        $data['photo'] = $image->store('images', 'public');
        return $data;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EncadreurFormRequest $request): RedirectResponse
    {
        Encadreur::create($this->extractData($request, new Encadreur()));
        return to_route('admin.encadreur.index')->with('success', 'Enregistré avec succès !');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EncadreurFormRequest $request, Encadreur $encadreur): RedirectResponse
    {
        $encadreur->update($this->extractData($request, $encadreur));
        return to_route('admin.encadreur.index')->with('success', 'Encadreur modifié avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Encadreur $encadreur): RedirectResponse
    {
        $encadreur->delete();
        return to_route('admin.encadreur.index')->with('success', 'Encadreur supprimé avec succès !');
    }
}
