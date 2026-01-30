<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'reference',
        'description',
        'date_debut',
        'date_fin',
        'date_limite',
        'nbre_places',
        'duree',
        'lieu',
        'type_stage',
        'remuneration',
        'status',
        'is_active',
        'is_publier',
        'domaine_id',
        'type_offre_id',
        'user_id',
        'updated_by',
    ];

    /**
     * 🔹 Relation MANY TO MANY avec Niveau
     */
    public function niveaux()
    {
        return $this->belongsToMany(
            Niveau::class,
            'niveau_offre',   // table pivot
            'offre_id',
            'niveau_id'
        )->withTimestamps();
    }

    /**
     * Relation MANY TO ONE : Domaine
     */
    public function domaine()
    {
        return $this->belongsTo(Domaine::class);
    }

    /**
     * Relation MANY TO ONE : TypeOffre
     */
    public function typeOffre()
    {
        return $this->belongsTo(TypeOffre::class);
    }

    /**
     * Relation MANY TO ONE : Créateur de l'offre
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Utilisateur ayant modifié l'offre
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }
}
