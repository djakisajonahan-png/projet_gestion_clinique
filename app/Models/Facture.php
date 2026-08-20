<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'consultation_id',
        'numero_facture',
        'montant_total',
        'date_emission',
        'statut'
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }
}