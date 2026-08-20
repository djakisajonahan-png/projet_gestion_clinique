<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'rendez_vous_id', 
        'diagnostic', 
        'traitement_prescrit', 
        'poids', 
        'taille', 
        'pression_arterielle'
    ];

    // Relation avec RendezVous
    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class);
    }

    // Relation avec Patient via RendezVous
    public function patient()
    {
        return $this->hasOneThrough(Patient::class, RendezVous::class, 'id', 'id', 'rendez_vous_id', 'patient_id');
    }

    // Relation avec Medecin via RendezVous
    public function medecin()
    {
        return $this->hasOneThrough(Medecin::class, RendezVous::class, 'id', 'id', 'rendez_vous_id', 'medecin_id');
    }

    // Ou plus simple : définir une méthode patient() qui passe par le rendez-vous
    // public function patient() { return $this->rendezVous->patient(); } // mais attention aux N+1
}