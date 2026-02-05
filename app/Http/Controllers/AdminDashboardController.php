<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription; // importer ton modèle
use Illuminate\Support\Facades\DB; // importer DB

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistiques principales
        $totalInscriptions = Inscription::count();
        $recentInscriptions = Inscription::latest()->take(5)->get();

        // Exemple : nombre de visiteurs (si tu as une table visits)
        $totalVisitors = DB::table('visits')->count();

        // Répartition par genre
        $inscriptionsByGenre = Inscription::select('genre', DB::raw('count(*) as total'))
            ->groupBy('genre')
            ->get();

        return view('admin.dashboard', compact(
            'totalInscriptions',
            'recentInscriptions',
            'totalVisitors',
            'inscriptionsByGenre'
        ));
    }
}
