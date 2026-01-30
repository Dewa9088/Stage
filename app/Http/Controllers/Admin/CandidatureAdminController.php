<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Candidature, TypeOffre, Niveau, Domaine, Stagiaire};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CandidatureAccepteeMail;
use App\Mail\CandidatureRefuseeMail;

class CandidatureAdminController extends Controller
{
    public function index(Request $request)
    {
        $candidatures = Candidature::with([
            'user.profile',
            'offre.domaine',
            'offre.typeOffre',
            'offre.niveaux',
        ])
            ->when($request->type_offre_id, function ($q) use ($request) {
                $q->whereHas(
                    'offre',
                    fn($o) =>
                    $o->where('type_offre_id', $request->type_offre_id)
                );
            })
            ->when($request->niveau_id, function ($q) use ($request) {
                $q->whereHas(
                    'offre.niveaux',
                    fn($n) =>
                    $n->where('niveaux.id', $request->niveau_id)
                );
            })
            ->when($request->domaine_id, function ($q) use ($request) {
                $q->whereHas(
                    'offre',
                    fn($o) =>
                    $o->where('domaine_id', $request->domaine_id)
                );
            })
            ->latest()
            ->paginate(10);

        return view('admin.candidatures.index', [
            'candidatures' => $candidatures,
            'typesOffre'   => TypeOffre::all(),
            'niveaux'      => Niveau::all(),
            'domaines'     => Domaine::all(),
        ]);
    }

    public function show(Candidature $candidature)
    {
        $candidature->load([
            'user.profile',
            'user.document',
            'offre.domaine',
            'offre.typeOffre',
            'offre.niveaux',
        ]);

        return view('admin.candidatures.show', compact('candidature'));
    }

    public function status(Request $request, Candidature $candidature)
    {
        $request->validate([
            'status' => 'required|in:brouillon,acceptee,refusee',
            'rejection_reason' => 'nullable|string'
        ]);


        $candidature->status = $request->status;

        if ($request->status === 'refusee') {
            $candidature->rejection_reason = $request->rejection_reason;
        } else {
            $candidature->rejection_reason = null;
        }

        $candidature->save();

        // Envoi email
        if ($request->status === 'acceptee') {
            Mail::to($candidature->user->email)
                ->send(new CandidatureAccepteeMail($candidature));
        }

        if ($request->status === 'refusee') {
            Mail::to($candidature->user->email)
                ->send(new CandidatureRefuseeMail($candidature));
        }
        if ($request->status === 'acceptee') {

            // Sécurité : éviter doublon
            if (!Stagiaire::where('user_id', $candidature->user_id)->exists()) {

                Stagiaire::create([
                    'user_id'       => $candidature->user_id,
                    'niveau_etude'  => $candidature->user->profile->niveau_etude ?? 'Non défini',
                    'specialite'    => $candidature->user->profile->filiere ?? 'Non défini',
                    'statut_stage'      => 'en_cours',
                ]);
            }

            // Gestion du rôle
            $user = $candidature->user;

            $user->syncRoles(['stagiaires']); // Spatie ✅
        }


        return redirect()
            ->route('admin.candidature.index')
            ->with('success', 'Statut mis à jour et email envoyé.');
    }
}
