<?php

namespace App\Http\Requests\Stagiaire;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Profile;

class ProfileStagiaireFormRequest extends FormRequest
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
            'user_id' => ['nullable'],
            'matricule' => ['required'],
            'telephone' => ['required'],
            'date_naissance' => ['required'],
            'lieu_naissance' => ['required'],
            'adresse' => ['required'],
            'ville' => ['required'],
            'genre' => ['required'],
            'photo' => ['image', 'max:2000']
        ];
    }
}
