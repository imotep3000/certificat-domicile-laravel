<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitant extends Model
{
    protected $fillable = [
        'nomHabitant',
        'prenomHabitant',
        'telephone',
        'date_naissance',
        'lieu_naissance',
        'numero_maison',
        'maison_id',
    ];
}
