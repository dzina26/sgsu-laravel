<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jury extends Model
{
    protected $fillable = [
        'soutenance_id',
        'enseignant_id',
        'role_jury',
    ];

    public function soutenance()
    {
        return $this->belongsTo(Soutenance::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }
}