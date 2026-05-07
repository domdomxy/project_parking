@extends('layouts.app')
@section('title', 'Réservations')

@section('content')
<div class="page-header">
    <h2>🎫 Réservations / Entrées-Sorties</h2>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">+ Nouvelle entrée</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Immatriculation</th>
                <th>Place</th>
                <th>Entrée</th>
                <th>Sortie</th>
                <th>Durée</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $res)
            <tr>
                <td style="color:var(--muted);font-size:12px;">#{{ $res->id }}</td>
                <td><strong style="font-family:'Space Mono',monospace;">{{ $res->vehicule->immatriculation }}</strong></td>
                <td><span class="badge badge-yellow">{{ $res->place->numero }}</span></td>
                <td>{{ $res->heure_entree->format('d/m H:i') }}</td>
                <td>{{ $res->heure_sortie ? $res->heure_sortie->format('d/m H:i') : '—' }}</td>
                <td>{{ $res->duree_heures }}h</td>
                <td>
                    @if($res->montant)
                        <strong style="color:var(--accent);">{{ number_format($res->montant, 2) }} DT</strong>
                    @else —
                    @endif
                </td>
                <td>
                    @if($res->statut === 'en_cours')
                        <span class="badge badge-red">En cours</span>
                    @else
                        <span class="badge badge-green">Terminée</span>
                    @endif
                </td>
                <td style="display:flex;gap:4px;flex-wrap:wrap;">
                    @if($res->statut === 'en_cours')
                    <form method="POST" action="{{ route('reservations.checkout', $res) }}">
                        @csrf
                        <button type="submit" class="btn btn-blue btn-sm">⬆ Sortie</button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('reservations.destroy', $res) }}"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:24px;">Aucune réservation.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $reservations->links() }}</div>
</div>
@endsection
