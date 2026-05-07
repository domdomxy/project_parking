@extends('layouts.app')
@section('title', 'Places')

@section('content')
<div class="page-header">
    <h2>🅿 Gestion des Places</h2>
    <a href="{{ route('places.create') }}" class="btn btn-primary">+ Ajouter une place</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Tarif / heure</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($places as $place)
            <tr>
                <td><strong style="font-family:'Space Mono',monospace;">{{ $place->numero }}</strong></td>
                <td>
                    @if($place->type === 'voiture') 🚗
                    @elseif($place->type === 'moto') 🏍
                    @else 🚛 @endif
                    {{ ucfirst($place->type) }}
                </td>
                <td>
                    @if($place->statut === 'libre')
                        <span class="badge badge-green">Libre</span>
                    @else
                        <span class="badge badge-red">Occupée</span>
                    @endif
                </td>
                <td>{{ number_format($place->tarif_heure, 2) }} DT</td>
                <td style="display:flex;gap:6px;">
                    <a href="{{ route('places.edit', $place) }}" class="btn btn-ghost btn-sm">✏ Modifier</a>
                    <form method="POST" action="{{ route('places.destroy', $place) }}"
                          onsubmit="return confirm('Supprimer cette place ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑 Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px;">Aucune place enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $places->links() }}</div>
</div>
@endsection
