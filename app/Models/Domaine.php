<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domaine extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'statut',
    ];

    /**
     * 🔹 Relation ONE TO MANY
     * Un domaine possède plusieurs offres
     */
    public function offres()
    {
        return $this->hasMany(Offre::class);
    }
}
