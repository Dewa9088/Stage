<?php

namespace App\Http\Requests\Internaute;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Stage;

class StagiaireFormRequestApp extends FormRequest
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
            'rapprot' => ['nullable'],
            'theme' => ['nullable'],
            'date_deb' => ['nullable'],
            'date_fin' => ['nullable'],
            'note' => ['nullable'],
            'encadreur_id' => ['nullable'],
            'candidature_id' => ['nullable'],
            'stagiaire_id' => ['nullable']
        ];
    }
}
