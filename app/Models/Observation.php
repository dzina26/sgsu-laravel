<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Observation extends Model
{
    use HasFactory;

    protected $fillable = [
        'memoire_id',
        'user_id',
        'contenu',
        'type',
    ];

    /*
    |------------------------------------------------------------------
    | RELATIONS
    |------------------------------------------------------------------
    */

    // mémoire concerné
    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    // auteur de l'observation
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |------------------------------------------------------------------
    | ACCESSORS
    |------------------------------------------------------------------
    */

    public function getTypeLabelAttribute()
    {
        return match ($this->type) {

            'correction' => 'Correction',
            'remarque'   => 'Remarque',
            'validation' => 'Validation',
            'information'=> 'Information',

            default => 'Observation',
        };
    }
}