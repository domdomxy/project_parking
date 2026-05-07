@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="page-header">
    <h2>📊 Tableau de bord</h2>
    <span style="color:var(--muted);font-size:13px;">{{ now()->format('d/m/Y — H:i') }}</span>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="label">Total places</div>
        <div class="value">{{ $stats['total_places'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Places libres</div>
        <div class="value green">{{ $stats['places_libres'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Places occupées</div>
        <div class="value red">{{ $stats['places_occupees'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Véhicules enregistrés</div>
        <div class="value blue">{{ $stats['total_vehicules'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Entrées en cours</div>
        <div class="value accent">{{ $stats['reservations_actives'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Recette du jour</div>
        <div class="value accent">{{ number_format($stats['recette_du_jour'], 2) }} DT</div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h3 style="font-family:'Space Mono',monospace;font-size:15px;">🚗 Véhicules actuellement garés</h3>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary btn-sm">+ Nouvelle entrée</a>
    </div>

    @if($reservations_recentes->isEmpty())
        <p style="color:var(--muted);text-align:center;padding:24px;">Aucun véhicule actuellement dans le parking.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Immatriculation</th>
                    <th>Véhicule</th>
                    <th>Place</th>
                    <th>Entrée</th>
                    <th>Durée</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations_recentes as $res)
                <tr>
                    <td><strong style="font-family:'Space Mono',monospace;">{{ $res->vehicule->immatriculation }}</strong></td>
                    <td>{{ $res->vehicule->marque }} {{ $res->vehicule->modele }}</td>
                    <td><span class="badge badge-yellow">{{ $res->place->numero }}</span></td>
                    <td>{{ $res->heure_entree->format('H:i') }}</td>
                    <td>{{ $res->duree_heures }}h</td>
                    <td>
                        <form method="POST" action="{{ route('reservations.checkout', $res) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-blue btn-sm">⬆ Sortie</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
