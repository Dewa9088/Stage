<?php

namespace App\Http\Controllers\Superviseur;

use App\Models\Rapport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RapportsSupController extends Controller
{
    /**
     * Liste des rapports à corriger
     */
    public function index()
    {
        $rapports = Rapport::with('stagiaire.user.profile')
            ->where('statut', 'soumis')
            ->latest()
            ->get();

        return view('responsable.rapports.index', compact('rapports'));
    }

    /**
     * Correction + commentaire + note
     */
    public function corriger(Request $request, Rapport $rapport)
    {
        $request->validate([
            'note' => 'required|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
        ]);

        $rapport->update([
            'commentaire' => $request->commentaire,
            'statut'      => 'corrige',
        ]);

        // 👉 si tu veux stocker la note ailleurs (table notes)
        // Note::create([...]);

        return redirect()
            ->route('responsable.rapports.index')
            ->with('success', 'Rapport corrigé avec succès');
    }
}
