<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Justificatif extends Model
{
    protected $fillable = ['habitant_id', 'piece_proprietaire', 'validate', 'maison_id'];

    public function habitant()
    {
        return $this->belongsTo(Habitant::class);
    }
    
    public function maison()
    {
        return $this->belongsTo(Maison::class);
    }
}
