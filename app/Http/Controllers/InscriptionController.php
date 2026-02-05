<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;

class InscriptionController extends Controller
{
    // Afficher le formulaire
    public function create()
    {
        return view('inscription');
    }

    // Enregistrer l'inscription
    public function store(Request $request)
    {
        Inscription::create($request->only([
            'nom',
            'prenom',
            'age',
            'email',
            'telephone',
            'niveau_etude',
            'genre',
            'ville',
            'motivation'
        ]));


        return redirect()->back()->with('success', 'Inscription enregistrée avec succès.');
    }
}

