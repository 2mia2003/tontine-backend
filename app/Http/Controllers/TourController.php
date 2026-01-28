<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;
use App\Models\Membre;
use App\Models\Paiement;
use App\Models\Tontine;

class TourController extends Controller
{
     public function choisirBeneficiaire(Request $request)
{
    $request->validate([
        'id_tontine' => 'required|exists:tontines,id',
        'id_utilisateur' => 'required|exists:users,id',
        'periode' => 'required|integer',
    ]);

    // 1️⃣ Vérifier que tous les membres ont payé ce tour
    $nbMembres = Membre::where('id_tontine', $request->id_tontine)->count();
    $paiements = Paiement::where('id_tontine', $request->id_tontine)
        ->where('periode', $request->periode)
        ->count();

    if($paiements < $nbMembres){
        return response()->json([
            'status' => false,
            'message' => 'Tous les membres doivent payer avant de choisir le bénéficiaire.'
        ], 400);
    }

    // 2️⃣ Vérifier que l'utilisateur n'a pas déjà été bénéficiaire
    $exists = Tour::where('id_tontine', $request->id_tontine)
        ->where('id_utilisateur', $request->id_utilisateur)
        ->exists();

    if($exists){
        return response()->json([
            'status' => false,
            'message' => 'Cet utilisateur a déjà été bénéficiaire.'
        ], 400);
    }

    // 3️⃣ Calculer le montant reçu
    $tontine = Tontine::find($request->id_tontine);
    $montant = $nbMembres * $tontine->montant_cotisation;

    // 4️⃣ Créer le tour
    $tour = Tour::create([
        'id_tontine' => $request->id_tontine,
        'id_utilisateur' => $request->id_utilisateur,
        'periode' => $request->periode,
        'montant_recu' => $montant,
        'date_reception' => now()
    ]);

    return response()->json([
        'status' => true,
        'data' => $tour
    ]);
}

public function getTours($id_tontine)
    {
        $tours = Tour::with('utilisateur')->where('id_tontine', $id_tontine)->get();
        return response()->json([
            'status' => true,
            'data' => $tours
        ]);
    }

}
