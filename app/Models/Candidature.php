<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = [
        'user_id',
        'offre_id',
        'disponibilite',
        'status',
        'step',
        'is_completed',
    ];

    // Relations si besoin
    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typeOffre()
    {
        return $this->belongsTo(TypeOffre::class);
    }

    public function domaine()
    {
        return $this->belongsTo(Domaine::class);
    }

    public function niveaux()
    {
        return $this->belongsToMany(Niveau::class);
    }
}
