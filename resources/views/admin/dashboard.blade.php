@extends('layouts.admin')

@section('content')
<div class="stats-grid">
    <div class="stat-card card-green">
        <h3>📋 Total Inscriptions</h3>
        <p>{{ $totalInscriptions }}</p>
    </div>

    <div class="stat-card card-red">
        <h3>👀 Total Visiteurs</h3>
        <p>{{ $totalVisitors }}</p>
    </div>

    <div class="stat-card card-yellow">
        <h3>⚖️ Répartition par Genre</h3>
        <ul>
            @foreach($inscriptionsByGenre as $stat)
                <li>{{ $stat->genre }} : <strong>{{ $stat->total }}</strong></li>
            @endforeach
        </ul>
    </div>

    <div class="stat-card card-purple">
        <h3>🕒 Dernières Inscriptions</h3>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Ville</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentInscriptions as $inscription)
                    <tr>
                        <td>{{ $inscription->nom }}</td>
                        <td>{{ $inscription->prenom }}</td>
                        <td>{{ $inscription->email }}</td>
                        <td>{{ $inscription->ville }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
