<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Candidature;

class CandidatureFormRequest extends FormRequest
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
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'offre_id' => ['required', 'integer', 'exists:offres,id'],
            'motivation_letter' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'recommendation' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'status' => ['nullable', 'string'],
        ];
    }
}
