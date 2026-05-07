@extends('layouts.app')
@section('title', 'Véhicules')

@section('content')
<div class="page-header">
    <h2>🚗 Gestion des Véhicules</h2>
    <a href="{{ route('vehicules.create') }}" class="btn btn-primary">+ Ajouter un véhicule</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Marque / Modèle</th>
                <th>Type</th>
                <th>Propriétaire</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vehicules as $v)
            <tr>
                <td><strong style="font-family:'Space Mono',monospace;color:var(--accent);">{{ $v->immatriculation }}</strong></td>
                <td>{{ $v->marque }} {{ $v->modele }}</td>
                <td>
                    @if($v->type === 'voiture') <span class="badge badge-blue">🚗 Voiture</span>
                    @elseif($v->type === 'moto') <span class="badge badge-yellow">🏍 Moto</span>
                    @else <span class="badge badge-green">🚛 Camion</span>
                    @endif
                </td>
                <td>{{ $v->proprietaire }}</td>
                <td>{{ $v->telephone ?? '—' }}</td>
                <td style="display:flex;gap:6px;">
                    <a href="{{ route('vehicules.edit', $v) }}" class="btn btn-ghost btn-sm">✏ Modifier</a>
                    <form method="POST" action="{{ route('vehicules.destroy', $v) }}"
                          onsubmit="return confirm('Supprimer ce véhicule ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">Aucun véhicule enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $vehicules->links() }}</div>
</div>
@endsection
