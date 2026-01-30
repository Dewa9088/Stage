<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stage extends Model
{
    protected $fillable = [
        'stagiaire_id',
        'offre_id',
        'entreprise',
        'theme_stage',
        'date_debut',
        'date_fin',
        'annee',
        'statut_stage',
        'note_finale',
    ];


    public function stagiaire(): BelongsTo
    {
        return $this->belongsTo(Stagiaire::class);
    }

    public function encadreur(): BelongsTo
    {
        return $this->belongsTo(Encadreur::class);
    }

    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class);
    }
    /** 🔗 relation avec User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** ✅ RELATION MANQUANTE */
    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    /** (optionnel) relation avec stages */
    public function stages()
    {
        return $this->hasMany(Stage::class);
    }
}
