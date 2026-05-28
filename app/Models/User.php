<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'matricule',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Mémoire étudiant
    public function memoires()
    {
        return $this->hasMany(Memoire::class, 'user_id');
    }

    // Mémoire encadreur
    public function memoiresEncadres()
    {
        return $this->hasMany(Memoire::class, 'encadreur_id');
    }

    // Observations
    public function observations()
    {
        return $this->hasMany(Observation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ROLES HELPERS
    |--------------------------------------------------------------------------
    */

    public function isEtudiant()
    {
        return $this->role === 'etudiant';
    }

    public function isEncadreur()
    {
        return $this->role === 'encadreur';
    }

    public function isResponsable()
    {
        return $this->role === 'responsable';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}