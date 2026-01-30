<?php

namespace App\Http\Controllers\Stagiaire;

use App\Models\Rapport;
use App\Models\Stagiaire;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Stagiaire\RapportFormRequest;
use App\Notifications\RapportEnvoyeNotification;

class StagiaireController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stagiaire = Stagiaire::where('user_id', Auth::id())->firstOrFail();

        $rapports = $stagiaire->rapports()
            ->latest()
            ->paginate(8);

        return view('stagiaire.stagiaires.index', compact('rapports'));
    }

    public function store(RapportFormRequest $request)
    {
        $stagiaire = Stagiaire::where('user_id', Auth::id())->firstOrFail();

        $path = $request->file('fichier_rapport')
            ->store('rapports', 'public');

        $rapport = Rapport::create([
            'stagiaire_id' => $stagiaire->id,
            'semaine' => $request->semaine,
            'fichier_rapport' => $path,
            'commentaire' => $request->commentaire,
            'statut' => 'soumis',
        ]);

        // 🔔 Notification encadreur
        if ($stagiaire->encadreur && $stagiaire->encadreur->user) {
            $stagiaire->encadreur->user
                ->notify(new RapportEnvoyeNotification($rapport));
        }

        return back()->with('success', 'Rapport envoyé avec succès');
    }

    public function download($id)
    {
        $rapport = Rapport::findOrFail($id);

        return response()->download(
            storage_path('app/public/' . $rapport->fichier_rapport)
        );
    }
}
