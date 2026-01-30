<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Candidature;
use App\Models\Offre;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            // EXISTANT (ON CONSERVE)
            'totalUsers' => User::count(),
            'usersByRole' => Role::withCount('users')->get(),
            'totalCandidats' => Candidature::distinct('user_id')->count(),
            'totalOffres' => Offre::count(),
            'totalCandidatures' => Candidature::count(),

            'offresParAnnee' => Offre::select(
                DB::raw('YEAR(created_at) as annee'),
                DB::raw('COUNT(*) as total')
            )
                ->groupBy('annee')
                ->orderBy('annee', 'desc')
                ->get(),

            // NOUVELLES STATS
            'candidaturesEnAttente' => Candidature::where('status', 'en_cours')->count(),
            'candidaturesAcceptees' => Candidature::where('status', 'acceptee')->count(),
            'candidaturesRejetees' => Candidature::where('status', 'rejetee')->count(),

            // CE MOIS
            'offresCeMois' => Offre::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),

            'candidaturesCeMois' => Candidature::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),

            // ACTIVITÉS RÉCENTES
            'recentUsers' => User::latest()->limit(5)->get(),
            'recentCandidatures' => Candidature::with('user', 'offre')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
