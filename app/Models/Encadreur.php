<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encadreur extends Model
{


    protected $fillable = [
        'user_id',
        'titre',
        'specialite',
        'telephone',
        'photo',
    ];

    public function stagiaires()
    {
        return $this->belongsToMany(
            Stagiaire::class,
            'encadreur_stagiaire',
            'encadreur_id',
            'stagiaire_id'
        )->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
