<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class AuthFormRequest extends FormRequest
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
            'email' => ['required'],
            'password' => ['required', 'min:4', 'max:12']
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'L\'email est requis',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Minimum 4 caracteres',
            'password.required' => 'Maximum 12 caracteres',
        ];
    }
}
