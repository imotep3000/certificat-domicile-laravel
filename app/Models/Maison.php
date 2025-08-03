<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maison extends Model
{
    
    protected $fillable = [
        'numMaison',
        'description',
        'quartier_id',
        'proprietaire_id',
    ];

    public function quartier()
    {
        return $this->belongsTo(Quartier::class);
    }

    public function proprietaire()
    {
        return $this->belongsTo(Proprietaire::class);
    }
}
