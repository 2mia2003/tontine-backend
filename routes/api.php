 <?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\TourController;
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['jwt.auth'])->group(function () {
    Route::post('/tontine', [TontineController::class, 'create']);
    Route::get('/mes-tontines', [TontineController::class, 'mesTontines']);
 Route::post('/membre', [MembreController::class, 'store']); 
  Route::post('/tontines/{id_tontine}/membres', [MembreController::class, 'store']); // <--- POST ici
    Route::get('/tontines/{id_tontine}/membres', [MembreController::class, 'getByTontine']);
 // Paiements
    Route::post('/paiement', [PaiementController::class, 'addPayment']);
Route::get('/paiements/{id_tontine}/{periode}', [PaiementController::class, 'getPaiements']);

// Tours / bénéficiaires
Route::post('/tour/beneficiaire', [TourController::class, 'choisirBeneficiaire']);
Route::get('/tours/{id_tontine}', [TourController::class, 'getTours']); 


});

