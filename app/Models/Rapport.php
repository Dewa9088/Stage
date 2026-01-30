<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stagiaire;

class Rapport extends Model
{
    protected $fillable = [
        'stagiaire_id',
        'semaine',
        'fichier_rapport',
        'commentaire',
        'statut',
    ];

    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class);
    }
}
