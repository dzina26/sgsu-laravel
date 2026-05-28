<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Memoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'encadreur_id',
        'titre',
        'description',
        'fichier',
        'version',
        'statut',
        'progression',
        'date_depot',
        'motif_rejet',
    ];

    protected $casts = [
        'date_depot' => 'datetime',
    ];

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function encadreur()
    {
        return $this->belongsTo(User::class, 'encadreur_id');
    }

    public function observations()
    {
        return $this->hasMany(Observation::class);
    }

    public function soutenance()
    {
        return $this->hasOne(Soutenance::class);
    }
}