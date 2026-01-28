<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $fillable = ['nom_utilisateur','telephone','email','mot_de_passe','role'];
    protected $hidden = ['mot_de_passe'];

    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims() {
        return [];
    }

    public function getAuthPassword() {
        return $this->mot_de_passe;
    }

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function tontines() {
    return $this->belongsToMany(
        Tontine::class,
        'membres',
        'id_utilisateur',
        'id_tontine'
    )->withPivot('role', 'date_adhesion', 'position');
}

}

