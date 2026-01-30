<?php

namespace App\Http\Controllers\Stagiaire;

use App\Models\Profile;
use App\Models\Rapport;
use App\Models\Stagiaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeStagiaireController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stagiaire = Stagiaire::where('user_id', Auth::id())->firstOrFail();

        $rapports = $stagiaire->rapports()
            ->latest()
            ->take(5) // aperçu
            ->get();

        $stats = [
            'total' => $stagiaire->rapports()->count(),
            'soumis' => $stagiaire->rapports()->where('statut', 'soumis')->count(),
            'corrige' => $stagiaire->rapports()->where('statut', 'corrige')->count(),
        ];

        $profile = Profile::firstOrNew(['user_id' => Auth::id()]);

        return view('stagiaire.home', compact(
            'stagiaire',
            'rapports',
            'stats',
            'profile'
        ));
    }
}
