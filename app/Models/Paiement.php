<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{ 
    use HasFactory;

    protected $fillable = [
        'id_tontine',
        'id_utilisateur',
        'montant',
        'periode',
        'date_versement'
    ];

    public function membre()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'id_tontine');
    }
}
