<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Tour;

class PaiementController extends Controller
{
    // Ajouter un paiement
    public function addPayment(Request $request)
{
    $request->validate([
        'id_tontine' => 'required|exists:tontines,id',
        'id_utilisateur' => 'required|exists:users,id',
        'periode' => 'required|integer',
    ]);

    // 1️⃣ vérifier que la tontine existe
    $tontine = Tontine::find($request->id_tontine);

    // 2️⃣ vérifier que l'utilisateur est membre de cette tontine
    $isMembre = Membre::where('id_tontine', $request->id_tontine)
        ->where('id_utilisateur', $request->id_utilisateur)
        ->exists();

    if (!$isMembre) {
        return response()->json([
            'status' => false,
            'message' => 'Cet utilisateur ne fait pas partie de la tontine.'
        ], 403);
    }

    // 3️⃣ vérifier s’il a déjà payé cette période
    $exists = Paiement::where('id_tontine', $request->id_tontine)
        ->where('id_utilisateur', $request->id_utilisateur)
        ->where('periode', $request->periode)
        ->exists();

    if ($exists) {
        return response()->json([
            'status' => false,
            'message' => 'Ce membre a déjà payé ce tour.'
        ], 400);
    }

    // 4️⃣ prendre le montant automatiquement depuis la tontine
    $montant = $tontine->montant_cotisation;

    // 5️⃣ enregistrer le paiement
    $paiement = Paiement::create([
        'id_tontine' => $request->id_tontine,
        'id_utilisateur' => $request->id_utilisateur,
        'montant' => $montant,
        'periode' => $request->periode,
        'date_versement' => now()
    ]);

    return response()->json([
        'status' => true,
        'data' => $paiement
    ]);
    // 6️⃣ Mettre à jour le statut de la tontine si nécessaire
if ($tontine->status === 'ouverte') {
    $tontine->status = 'en_cours';
    $tontine->save();
}

$nbMembres = Membre::where('id_tontine', $tontine->id)->count();
$nbTours = Tour::where('id_tontine', $tontine->id)->count();

if ($nbTours >= $nbMembres) {
    $tontine->status = 'fermee';
    $tontine->save();
}
}


    // Lister les paiements par tontine et période
    public function getPaiements($id_tontine, $periode)
    {
        $paiements = Paiement::where('id_tontine', $id_tontine)
            ->where('periode', $periode)
            ->get();

        return response()->json([
            'status' => true,
            'data' => $paiements
        ]);
    }
}

