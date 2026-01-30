<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cv' => 'nullable|mimes:pdf|max:2048',
            'lettre_motivation' => 'nullable|mimes:pdf|max:2048',
            'recommandation' => 'nullable|mimes:pdf|max:2048',
            'autre_document' => 'nullable|mimes:pdf|max:2048',
        ];
    }
}
