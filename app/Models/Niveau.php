<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'statut'];


    /**
     * 🔹 Relation MANY TO MANY avec Offre
     */
    public function offres()
    {
        return $this->belongsToMany(
            Offre::class,
            'niveau_offre',
            'niveau_id',
            'offre_id'
        )->withTimestamps();
    }
}
