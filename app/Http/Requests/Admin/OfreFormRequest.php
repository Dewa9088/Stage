<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OfreFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'date_limite' => ['nullable', 'date'],

            'nbre_places' => ['required', 'integer', 'min:1'],
            'duree' => ['nullable', 'string'],
            'lieu' => ['nullable', 'string'],
            'type_stage' => ['nullable', 'string'],
            'remuneration' => ['nullable', 'numeric'],

            'domaine_id' => ['required', 'exists:domaines,id'],
            'type_offre_id' => ['required', 'exists:type_offres,id'],

            // MANY TO MANY
            'niveaux'   => 'required|array',
            'niveaux.*' => 'exists:niveaux,id',

        ];
    }
}
