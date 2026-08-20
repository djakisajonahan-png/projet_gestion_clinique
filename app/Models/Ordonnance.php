<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    protected $table = 'ordonnances';

    protected $fillable = [
        'consultation_id',
        'date_emission',
        'recommandations'
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function lignes()
    {
        return $this->hasMany(LigneOrdonnance::class);
    }
}