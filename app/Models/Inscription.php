<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    // Nom de la table si différent du pluriel "inscriptions"
    protected $table = 'inscription'; // ici ta table s'appelle "inscription"

    // Champs que l'on peut remplir en masse
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'niveau_etude',
        'ville',
        'age',
        'genre',
        'motivation'
    ];
}
