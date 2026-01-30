<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProfileFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /*
        |--------------------------------------------------------------------------
        | IDENTITÉ
        |--------------------------------------------------------------------------
        */
        if ($this->routeIs('internaute.profile.identite.update')) {
            return [
                'matricule' => ['nullable', 'string', 'max:255'],
                'prenom' => ['required', 'string', 'max:255'],

                'genre' => ['nullable', 'in:Homme,Femme,Autre'],
                'date_naissance' => ['nullable', 'date'],
                'lieu_naissance' => ['nullable', 'string', 'max:255'],
                'nationalite' => ['nullable', 'string', 'max:255'],

                'niveau_etude' => ['nullable', 'string', 'max:255'],
                'etablissement' => ['nullable', 'string', 'max:255'],
                'filiere' => ['nullable', 'string', 'max:255'],
                'etat_civil' => ['nullable', 'string', 'max:255'],

                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | INFORMATIONS FAMILIALES
        |--------------------------------------------------------------------------
        */
        if ($this->routeIs('internaute.famille.update')) {
            return [
                'situation_matrimoniale' => ['nullable', 'string', 'max:255'],
                'nom_personne' => ['nullable', 'string', 'max:255'],
                'relation' => ['nullable', 'string', 'max:255'],
                'telephone_personne' => ['nullable', 'string', 'max:20'],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | CONTACTS
        |--------------------------------------------------------------------------
        */
        if ($this->routeIs('internaute.contacts.update')) {
            return [
                'telephone' => ['required', 'string', 'max:20'],
                'telephone_urgence' => ['nullable', 'string', 'max:20'],

                'adresse' => ['nullable', 'string', 'max:255'],
                'ville' => ['nullable', 'string', 'max:255'],
                'pays' => ['nullable', 'string', 'max:255'],

                'compte_facebook' => ['nullable', 'string', 'max:255'],
                'compte_linkedin' => ['nullable', 'string', 'max:255'],
                'autre_compte' => ['nullable', 'string', 'max:255'],
            ];
        }

        return [];
    }
}
