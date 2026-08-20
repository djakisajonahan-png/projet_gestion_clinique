<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientWebController;
use App\Http\Controllers\SpecialiteWebController;
use App\Http\Controllers\MedecinWebController;
use App\Http\Controllers\RendezVousWebController;
use App\Http\Controllers\ConsultationWebController;
use App\Http\Controllers\MedicamentWebController;
use App\Http\Controllers\OrdonnanceWebController;
use App\Http\Controllers\LigneOrdonnanceWebController;
use App\Http\Controllers\FactureWebController;
use App\Http\Controllers\PaiementWebController;

// Routes publiques (pas besoin d'être connecté)
Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées (nécessitent d'être connecté)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [AuthController::class, 'home'])->name('home');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Patients
    Route::get('/patients', [PatientWebController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientWebController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientWebController::class, 'store'])->name('patients.store');
    Route::get('/patients/{id}', [PatientWebController::class, 'show'])->name('patients.show');
    Route::get('/patients/{id}/edit', [PatientWebController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{id}', [PatientWebController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{id}', [PatientWebController::class, 'destroy'])->name('patients.destroy');

    // Spécialités
    Route::get('/specialites', [SpecialiteWebController::class, 'index'])->name('specialites.index');
    Route::get('/specialites/create', [SpecialiteWebController::class, 'create'])->name('specialites.create');
    Route::post('/specialites', [SpecialiteWebController::class, 'store'])->name('specialites.store');
    Route::get('/specialites/{id}', [SpecialiteWebController::class, 'show'])->name('specialites.show');
    Route::get('/specialites/{id}/edit', [SpecialiteWebController::class, 'edit'])->name('specialites.edit');
    Route::put('/specialites/{id}', [SpecialiteWebController::class, 'update'])->name('specialites.update');
    Route::delete('/specialites/{id}', [SpecialiteWebController::class, 'destroy'])->name('specialites.destroy');

    // Médecins
    Route::get('/medecins', [MedecinWebController::class, 'index'])->name('medecins.index');
    Route::get('/medecins/create', [MedecinWebController::class, 'create'])->name('medecins.create');
    Route::post('/medecins', [MedecinWebController::class, 'store'])->name('medecins.store');
    Route::get('/medecins/{id}', [MedecinWebController::class, 'show'])->name('medecins.show');
    Route::get('/medecins/{id}/edit', [MedecinWebController::class, 'edit'])->name('medecins.edit');
    Route::put('/medecins/{id}', [MedecinWebController::class, 'update'])->name('medecins.update');
    Route::delete('/medecins/{id}', [MedecinWebController::class, 'destroy'])->name('medecins.destroy');

    // Rendez-vous
    Route::get('/rendez-vous', [RendezVousWebController::class, 'index'])->name('rendez_vous.index');
    Route::get('/rendez-vous/create', [RendezVousWebController::class, 'create'])->name('rendez_vous.create');
    Route::post('/rendez-vous', [RendezVousWebController::class, 'store'])->name('rendez_vous.store');
    Route::get('/rendez-vous/{id}', [RendezVousWebController::class, 'show'])->name('rendez_vous.show');
    Route::get('/rendez-vous/{id}/edit', [RendezVousWebController::class, 'edit'])->name('rendez_vous.edit');
    Route::put('/rendez-vous/{id}', [RendezVousWebController::class, 'update'])->name('rendez_vous.update');
    Route::delete('/rendez-vous/{id}', [RendezVousWebController::class, 'destroy'])->name('rendez_vous.destroy');

    // Consultations
    Route::get('/consultations', [ConsultationWebController::class, 'index'])->name('consultations.index');
    Route::get('/consultations/create', [ConsultationWebController::class, 'create'])->name('consultations.create');
    Route::post('/consultations', [ConsultationWebController::class, 'store'])->name('consultations.store');
    Route::get('/consultations/{id}', [ConsultationWebController::class, 'show'])->name('consultations.show');
    Route::get('/consultations/{id}/edit', [ConsultationWebController::class, 'edit'])->name('consultations.edit');
    Route::put('/consultations/{id}', [ConsultationWebController::class, 'update'])->name('consultations.update');
    Route::delete('/consultations/{id}', [ConsultationWebController::class, 'destroy'])->name('consultations.destroy');

    // Médicaments (avec route API)
    Route::get('/medicaments', [MedicamentWebController::class, 'index'])->name('medicaments.index');
    Route::get('/medicaments/create', [MedicamentWebController::class, 'create'])->name('medicaments.create');
    Route::post('/medicaments', [MedicamentWebController::class, 'store'])->name('medicaments.store');
    Route::get('/medicaments/{id}', [MedicamentWebController::class, 'show'])->name('medicaments.show');
    Route::get('/medicaments/{id}/edit', [MedicamentWebController::class, 'edit'])->name('medicaments.edit');
    Route::put('/medicaments/{id}', [MedicamentWebController::class, 'update'])->name('medicaments.update');
    Route::delete('/medicaments/{id}', [MedicamentWebController::class, 'destroy'])->name('medicaments.destroy');
    Route::get('/medicaments/search-api/{name}', [MedicamentWebController::class, 'searchApi'])->name('medicaments.search-api');

    // Ordonnances
    Route::get('/ordonnances', [OrdonnanceWebController::class, 'index'])->name('ordonnances.index');
    Route::get('/ordonnances/create', [OrdonnanceWebController::class, 'create'])->name('ordonnances.create');
    Route::post('/ordonnances', [OrdonnanceWebController::class, 'store'])->name('ordonnances.store');
    Route::get('/ordonnances/{id}', [OrdonnanceWebController::class, 'show'])->name('ordonnances.show');
    Route::get('/ordonnances/{id}/edit', [OrdonnanceWebController::class, 'edit'])->name('ordonnances.edit');
    Route::put('/ordonnances/{id}', [OrdonnanceWebController::class, 'update'])->name('ordonnances.update');
    Route::delete('/ordonnances/{id}', [OrdonnanceWebController::class, 'destroy'])->name('ordonnances.destroy');

    // Lignes d'ordonnances
    Route::get('/ligne_ordonnances', [LigneOrdonnanceWebController::class, 'index'])->name('ligne_ordonnances.index');
    Route::get('/ligne_ordonnances/create', [LigneOrdonnanceWebController::class, 'create'])->name('ligne_ordonnances.create');
    Route::post('/ligne_ordonnances', [LigneOrdonnanceWebController::class, 'store'])->name('ligne_ordonnances.store');
    Route::get('/ligne_ordonnances/{id}', [LigneOrdonnanceWebController::class, 'show'])->name('ligne_ordonnances.show');
    Route::get('/ligne_ordonnances/{id}/edit', [LigneOrdonnanceWebController::class, 'edit'])->name('ligne_ordonnances.edit');
    Route::put('/ligne_ordonnances/{id}', [LigneOrdonnanceWebController::class, 'update'])->name('ligne_ordonnances.update');
    Route::delete('/ligne_ordonnances/{id}', [LigneOrdonnanceWebController::class, 'destroy'])->name('ligne_ordonnances.destroy');

    // Factures
    Route::get('/factures', [FactureWebController::class, 'index'])->name('factures.index');
    Route::get('/factures/create', [FactureWebController::class, 'create'])->name('factures.create');
    Route::post('/factures', [FactureWebController::class, 'store'])->name('factures.store');
    Route::get('/factures/{id}', [FactureWebController::class, 'show'])->name('factures.show');
    Route::get('/factures/{id}/edit', [FactureWebController::class, 'edit'])->name('factures.edit');
    Route::put('/factures/{id}', [FactureWebController::class, 'update'])->name('factures.update');
    Route::delete('/factures/{id}', [FactureWebController::class, 'destroy'])->name('factures.destroy');

    // Paiements
    Route::get('/paiements', [PaiementWebController::class, 'index'])->name('paiements.index');
    Route::get('/paiements/create', [PaiementWebController::class, 'create'])->name('paiements.create');
    Route::post('/paiements', [PaiementWebController::class, 'store'])->name('paiements.store');
    Route::get('/paiements/{id}', [PaiementWebController::class, 'show'])->name('paiements.show');
    Route::delete('/paiements/{id}', [PaiementWebController::class, 'destroy'])->name('paiements.destroy');
});