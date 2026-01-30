<?php

namespace App\Http\Requests\Internaute;

use Illuminate\Foundation\Http\FormRequest;

class PostulerFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            /* ===============================
             | Identifiants
             =============================== */
            'user_id'  => ['required', 'exists:users,id'],
            'offre_id' => ['required', 'exists:offres,id'],

            /* ===============================
             | Fichiers (STEP 2)
             =============================== */
            'lettre_motivation' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'cv'                => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'recommendation'    => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'autre_fichier'     => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],

            /* ===============================
             | Informations complémentaires (STEP 1 ou 3)
             =============================== */
            'disponibilite'          => ['nullable', 'string', 'max:255'],
            'duree_stage'            => ['nullable', 'integer', 'min:1', 'max:24'],
            'date_debut_souhaitee'   => ['nullable', 'date', 'after_or_equal:today'],
            'description'            => ['nullable', 'string'],

            /* ===============================
             | Statut & workflow
             =============================== */
            'status' => ['nullable', 'in:brouillon,soumise,en_cours,acceptee,refusee'],
            'step'   => ['required', 'integer', 'min:1', 'max:4'],
            'is_completed' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required'  => 'Utilisateur requis.',
            'offre_id.required' => 'Offre requise.',

            'lettre_motivation.mimes' => 'La lettre de motivation doit être un PDF.',
            'cv.mimes'                => 'Le CV doit être un PDF.',
            'recommendation.mimes'    => 'La lettre de recommandation doit être un PDF.',
            'autre_fichier.mimes'     => 'Le fichier doit être PDF, DOC ou DOCX.',

            'duree_stage.integer' => 'La durée du stage doit être un nombre.',
            'date_debut_souhaitee.after_or_equal' =>
                'La date de début ne peut pas être antérieure à aujourd’hui.',

            'status.in' => 'Statut de candidature invalide.',
            'step.required' => 'Étape de candidature manquante.',
        ];
    }
}
