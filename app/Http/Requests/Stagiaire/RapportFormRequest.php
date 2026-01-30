<?php

namespace App\Http\Requests\Stagiaire;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Rapport;

class RapportFormRequest extends FormRequest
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
            'semaine' => ['required', 'string'],
            'fichier_rapport' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            'commentaire' => ['required', 'string'],
        ];
    }
}
