<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_tontine',
        'id_utilisateur',
        'periode',
        'montant_recu',
        'date_reception'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'id_tontine');
    }
    
}

