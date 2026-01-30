<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Niveau;
use App\Models\Contact;
use App\Models\Domaine;
use App\Models\TypeOffre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageMail;

class ContactController extends Controller
{
    /**
     * Page contact
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Liste des offres avec filtres (route /offres)
     */
    public function offre(Request $request)
    {
        $query = Offre::with(['domaine', 'typeOffre', 'niveaux'])
            ->where('is_active', true);

        // 🔹 Filtre type d'offre
        if ($request->filled('type_offre_id')) {
            $query->where('type_offre_id', $request->type_offre_id);
        }

        // 🔹 Filtre domaine
        if ($request->filled('domaine_id')) {
            $query->where('domaine_id', $request->domaine_id);
        }

        // 🔹 Filtre niveau (relation many-to-many)
        if ($request->filled('niveau_id')) {
            $query->whereHas('niveaux', function ($q) use ($request) {
                $q->where('niveaux.id', $request->niveau_id);
            });
        }

        $offres = $query
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('offres', [
            'offres'       => $offres,
            'types_offres' => TypeOffre::select('id', 'nom')->orderBy('nom')->get(),
            'domaines'     => Domaine::select('id', 'nom')->orderBy('nom')->get(),
            'niveaux'      => Niveau::select('id', 'nom')->orderBy('nom')->get(),
        ]);
    }

    /**
     * Filtrage des offres (route /offres/filter)
     * 👉 Reutilise la logique de offre()
     */
    public function filter(Request $request)
    {
        return $this->offre($request);
    }

    /**
     * Détail d'une offre
     */
    /**
     * Détail d'une offre
     */
    public function show(int $id)
    {
        $offre = Offre::with([
            'domaine',
            'typeOffre',
            'niveaux',
            'user'
        ])->findOrFail($id);

        // Si l'offre n'a pas de domaine, on évite la requête inutile
        $offresSimilaires = collect();

        if ($offre->domaine_id) {
            $offresSimilaires = Offre::with('domaine')
                ->where('domaine_id', $offre->domaine_id)
                ->where('id', '!=', $offre->id)
                ->latest()
                ->limit(4)
                ->get();
        }

        return view('detail', compact('offre', 'offresSimilaires'));
    }



    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Sauvegarde BD
        $contact = Contact::create($data);

        // Envoi Email
        Mail::to(config('mail.from.address'))
            ->send(new ContactMessageMail($contact));

        return back()->with('success', 'Message envoyé avec succès !');
    }
}
