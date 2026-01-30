<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'matricule',
        'prenom',
        'genre',
        'date_naissance',
        'lieu_naissance',
        'nationalite',

        'niveau_etude',
        'etablissement',
        'filiere',
        'etat_civil',

        'telephone',
        'telephone_urgence',
        'adresse',
        'ville',
        'pays',

        'compte_facebook',
        'compte_linkedin',
        'autre_compte',

        'situation_matrimoniale',
        'nom_personne',
        'relation',
        'telephone_personne',

        'photo',

        // ✅ états des sections
        'identite_complete',
        'famille_complete',
        'contact_complete',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
