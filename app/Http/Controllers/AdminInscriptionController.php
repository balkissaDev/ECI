<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminInscriptionController extends Controller
{
    //
    public function index()
    {
        $inscriptions = Inscription::latest()->get();
        return view('admin.inscriptions', compact('inscriptions'));
    }
}

