<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    protected $table = 'medicaments';

    protected $fillable = [
        'nom',
        'code',
        'forme',
        'indications',
        'prix_unitaire',
        'stock'
    ];
}