<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Membre extends Model
{
    use HasFactory;

    protected $table = 'membres';

    // Colonnes que tu peux remplir via create() ou update()
    protected $fillable = [
        'id_tontine',
        'id_utilisateur',
        'date_adhesion',
        'position',
        'role', // rôle dans la tontine
    ];

    // Relations

    // Un membre appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    // Un membre appartient à une tontine
    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'id_tontine');
    }
}

