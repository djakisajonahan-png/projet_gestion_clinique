<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = ['nom', 'prenom', 'date_naissance', 'telephone', 'email', 'adresse', 'mutuelle'];
}