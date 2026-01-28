<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Tontine extends Model
{
    use HasFactory;

     protected $fillable = [
    'nom',
    'description',
    'montant_cotisation',
    'frequence',
    'mode_rotation',
    'id_tresorier',
    'nombre_max_membres',
    'date_demarrage',
    'status'
];
}
