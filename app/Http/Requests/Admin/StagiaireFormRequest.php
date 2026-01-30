<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Stagiaire;

class StagiaireFormRequest extends FormRequest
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
        $rules = [
            'niveau_etude' => ['required', 'string'],
            'specialite'   => ['required', 'string'],
            'statut_stage' => ['required', 'string'],

            // MANY TO MANY
            'encadreurs'   => ['nullable', 'array'],
            'encadreurs.*' => ['exists:encadreurs,id'],
        ];

        // UNIQUEMENT À LA CRÉATION
        if ($this->isMethod('post')) {
            $rules['user_id'] = ['required', 'exists:users,id'];
        }

        return $rules;
    }
}
