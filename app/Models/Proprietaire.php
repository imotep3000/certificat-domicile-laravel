<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proprietaire extends Model
{
    protected $fillable = [
        'nomP',
        'prenomP',
        'telephone',
        'date_naissance',
        'lieu_naissance',
    ];


    public function maisons()
    {
        return $this->hasMany(Maison::class);
    }
}
