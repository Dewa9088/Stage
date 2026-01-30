<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Rapport;
use App\Models\Encadreur;

class Stagiaire extends Model
{
    protected $guarded = [];

    /** 🔗 User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** 🔗 STAGES */
    public function stages()
    {
        return $this->hasMany(Stage::class);
    }

    /** 🔗 RAPPORTS */
    public function rapports()
    {
        return $this->hasMany(Rapport::class);
    }

    /** 🔗 ENCADREURS (pivot) */
    public function encadreurs()
    {
        return $this->belongsToMany(
            Encadreur::class,
            'encadreur_stagiaire',
            'stagiaire_id',
            'encadreur_id'
        )->withTimestamps();
    }
}
