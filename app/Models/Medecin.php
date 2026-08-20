<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    protected $fillable = [
        'nom', 
        'prenom', 
        'specialite_id', 
        'telephone', 
        'email', 
        'diplome', 
        'annee_experience'
    ];

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }
}