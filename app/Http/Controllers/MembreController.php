<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\User;

class MembreController extends Controller
{
     public function store(Request $request, $id_tontine)
{
    // 1️⃣ Vérifier que la tontine existe
    $tontine = Tontine::find($id_tontine);
    if (!$tontine) {
        return response()->json([
            'status' => false,
            'message' => 'Tontine introuvable.'
        ], 404);
    }

    // 2️⃣ Valider les données du formulaire
    $request->validate([
        'nom_utilisateur' => 'required|string|max:50',
        'email' => 'required|email|max:100',
        'telephone' => 'required|string|max:20',
        'role' => 'required|in:admin,tresorier,membre'
    ]);

    // 3️⃣ Vérifier si l'utilisateur existe déjà
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        // 4️⃣ Si non, créer un nouvel utilisateur
        $user = User::create([
            'nom_utilisateur' => $request->nom_utilisateur,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'role' => 'membre', // rôle global, pas dans la tontine
            'mot_de_passe' => bcrypt('123456') // mot de passe par défaut
        ]);
    }

    // 5️⃣ Vérifier si l'utilisateur est déjà membre de cette tontine
    $exist = Membre::where('id_tontine', $id_tontine)
                    ->where('id_utilisateur', $user->id)
                    ->first();

    if ($exist) {
        return response()->json([
            'status' => false,
            'message' => 'Cet utilisateur est déjà membre de cette tontine.'
        ], 400);
    }

    // 6️⃣ Créer l’enregistrement dans la table membres
    $membre = Membre::create([
        'id_tontine' => $id_tontine,
        'id_utilisateur' => $user->id,
        'role' => $request->role,
        'date_adhesion' => now()
    ]);

    return response()->json([
        'status' => true,
        'data' => $membre
    ]);
}

    // Liste des membres d’une tontine
    public function list($id_tontine)
    {
        $membres = Membre::with('user')->where('id_tontine', $id_tontine)->get();
        return response()->json([
            'status' => true,
            'data' => $membres
        ]);
    }

    public function getByTontine($idTontine)
{
    $membres = Membre::with('user')
        ->where('id_tontine', $idTontine)
        ->get();

    return response()->json([
        'status' => true,
        'data' => $membres
    ]);
}

}


