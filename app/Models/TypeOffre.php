<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeOffre extends Model
{
    protected $table = 'type_offres';

    protected $fillable = [
        'nom',
    ];
}
