<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Stage;

class SatgeFormRequest extends FormRequest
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
        // UPDATE
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return [
                'entreprise'   => ['required', 'string', 'max:255'],
                'theme_stage'  => ['required', 'string', 'max:255'],
                'date_debut'   => ['required', 'date'],
                'date_fin'     => ['required', 'date', 'after_or_equal:date_debut'],
                'statut_stage' => ['required', 'in:en_cours,termine,abandonne'],
                'note_finale'  => ['nullable', 'integer', 'min:0', 'max:20'],
            ];
        }

        // ➕ STORE
        return [
            'stagiaire_id' => ['required', 'exists:stagiaires,id'],
            'entreprise'   => ['required', 'string', 'max:255'],
            'theme_stage'  => ['required', 'string', 'max:255'],
            'date_debut'   => ['required', 'date'],
            'date_fin'     => ['required', 'date', 'after:date_debut'],
            'annee'        => ['required', 'integer', 'min:2000', 'max:2100'],
        ];
    }
}
