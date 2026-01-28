<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request) {
    $request->validate([
        'nom_utilisateur'=>'required',
        'telephone'=>'required',
        'email'=>'required|email|unique:users',
        'mot_de_passe'=>'required|min:6',
        'role'=>'required'
    ]);

    $user = User::create([
        'nom_utilisateur'=>$request->nom_utilisateur,
        'telephone'=>$request->telephone,
        'email'=>$request->email,
        'role'=>$request->role,
        'mot_de_passe'=>Hash::make($request->mot_de_passe)
    ]);

    $token = JWTAuth::fromUser($user);
    return response()->json(['status'=>true,'user'=>$user,'token'=>$token]);
}
 public function login(Request $request){
    // Récupérer email et mot_de_passe envoyés par Angular
    $email = $request->input('email');
    $mot_de_passe = $request->input('mot_de_passe');

    // Vérification de base
    if (!$email || !$mot_de_passe) {
        return response()->json([
            'status' => false,
            'error' => 'Email et mot de passe requis'
        ], 400);
    }

    // JWT s'attend à 'password' → map ton champ mot_de_passe
    $credentials = [
        'email' => $email,
        'password' => $mot_de_passe
    ];

    try {
        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json([
                'status' => false,
                'error' => 'Email ou mot de passe incorrect'
            ], 401);
        }
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'error' => 'Erreur serveur : ' . $e->getMessage()
        ], 500);
    }

    // Récupérer l'utilisateur connecté
    $user = auth()->user(); // ou JWTAuth::user()

    // Retourner token + infos user
    return response()->json([
        'status' => true,
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'nom_utilisateur' => $user->nom_utilisateur,
            'email' => $user->email,
            'telephone' => $user->telephone,
            'role' => $user->role
        ]
    ]);
}


}
