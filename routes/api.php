<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\PatientController;
use App\Http\Controllers\API\MedecinController;
use App\Http\Controllers\API\PaiementController;
use App\Http\Controllers\API\ConsultationController;
use App\Http\Controllers\API\SpecialiteController;
use App\Http\Controllers\API\RendezVousController;
use App\Http\Controllers\API\MedicamentController;
use App\Http\Controllers\API\OrdonnanceController;
use App\Http\Controllers\API\LigneOrdonnanceController;
use App\Http\Controllers\API\FactureController;


Route::get('medecins', [MedecinController::class, 'index']);
Route::get('paiements', [PaiementController::class, 'index']);
Route::get('patients', [PatientController::class, 'index']);
Route::get('consultations', [ConsultationController::class, 'index']);
Route::get('specialites', [SpecialiteController::class, 'index']);
Route::get('rendez_vous', [RendezVousController::class, 'index']);
Route::get('medicaments', [MedicamentController::class, 'index']);
Route::get('ordonnances', [OrdonnanceController::class, 'index']);
Route::get('ligne-ordonnances', [LigneOrdonnanceController::class, 'index']);
Route::get('factures', [FactureController::class, 'index']);
