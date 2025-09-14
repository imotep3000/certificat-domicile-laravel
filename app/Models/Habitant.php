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
        'maison_id',
        'email',
        'duration',
    ];
    public function maison()
    {
        return $this->belongsTo(Maison::class);
    }
    public function justificatifs()
    {
        return $this->hasMany(Justificatif::class);
    }
}
