<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    protected $fillable = [
        'nom',
        'capacite',
        'localisation',
    ];

    public function soutenances()
    {
        return $this->hasMany(Soutenance::class);
    }
}