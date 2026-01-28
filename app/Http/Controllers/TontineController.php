<?php

namespace App\Http\Controllers;

 
use Illuminate\Http\Request;
use App\Models\Tontine;
use Tymon\JWTAuth\Facades\JWTAuth;

class TontineController extends Controller
{
    // Liste des tontines créées par l'utilisateur connecté
    public function mesTontines()
    {
        $user = JWTAuth::parseToken()->authenticate(); // récupère l'utilisateur depuis le token
        $tontines = Tontine::where('id_tresorier', $user->id)->get();

        return response()->json([
            'status' => true,
            'data' => $tontines
        ]);
    }

    // Création d'une tontine
    public function create(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate(); // récupère l'utilisateur depuis le token

        $request->validate([
            'nom' => 'required|string|max:100',
            'montant_cotisation' => 'required|integer|min:0',
            'frequence' => 'required|in:journalier,hebdomadaire,mensuel',
            'mode_rotation' => 'required|in:ordre,aleatoire,priorite',
            'nombre_max_membres' => 'required|integer|min:1',
            'date_demarrage' => 'required|date',
        ]);

        $tontine = Tontine::create([
            'nom' => $request->nom,
            'description' => $request->description ?? '',
            'montant_cotisation' => $request->montant_cotisation,
            'frequence' => $request->frequence,
            'mode_rotation' => $request->mode_rotation,
            'id_tresorier' => $user->id,
            'nombre_max_membres' => $request->nombre_max_membres,
            'date_demarrage' => $request->date_demarrage,
        ]);

        return response()->json([
            'status' => true,
            'data' => $tontine
        ]);
    }

    // Liste de toutes les tontines (facultatif)
    public function list()
    {
        $tontines = Tontine::all();
        return response()->json([
            'status' => true,
            'data' => $tontines
        ]);
    }
}
