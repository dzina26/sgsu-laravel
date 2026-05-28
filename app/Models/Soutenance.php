<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Soutenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'memoire_id',
        'salle_id',
        'date_heure',
        'statut',
        'duree',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    /*
    |----------------------------------
    | RELATIONS
    |----------------------------------
    */

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function jurys()
    {
        return $this->hasMany(Jury::class);
    }
}