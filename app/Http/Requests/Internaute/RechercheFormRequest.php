<?php

namespace App\Http\Requests\Internaute;

use Illuminate\Foundation\Http\FormRequest;

class RechercheFormRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette demande.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Vous pouvez ajouter une logique d'autorisation ici si nécessaire
    }

    /**
     * Obtient les règles de validation qui s'appliquent à la demande.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_offre_id' => ['nullable', 'integer', 'exists:type_offres,id'],
            'domaine_id' => ['nullable', 'integer', 'exists:domaines,id'],
            'niveau_id' => ['nullable', 'integer', 'exists:niveaux,id'],
        ];
    }

    /**
     * Obtient les messages d'erreur personnalisés pour les règles de validation.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'type_offre_id.integer' => 'Le type d\'offre doit être un entier.',
            'type_offre_id.exists' => 'Le type d\'offre sélectionné est invalide.',
            'domaine_id.integer' => 'Le domaine doit être un entier.',
            'domaine_id.exists' => 'Le domaine sélectionné est invalide.',
            'niveau_id.integer' => 'Le niveau doit être un entier.',
            'niveau_id.exists' => 'Le niveau sélectionné est invalide.',
        ];
    }
}
