@extends('layouts.app')
@section('title', 'Nouvelle entrée')

@section('content')
<div class="page-header">
    <h2>🎫 Enregistrer une Entrée</h2>
    <a href="{{ route('reservations.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:520px;">
    @if($places->isEmpty())
        <div class="alert alert-danger">❌ Aucune place libre disponible ! Attendez une sortie.</div>
    @else
    <form method="POST" action="{{ route('reservations.store') }}">
        @csrf

        <div class="form-group">
            <label>Véhicule</label>
            <select name="vehicule_id" required>
                <option value="">-- Sélectionner un véhicule --</option>
                @foreach($vehicules as $v)
                <option value="{{ $v->id }}" {{ old('vehicule_id') == $v->id ? 'selected' : '' }}>
                    {{ $v->immatriculation }} — {{ $v->marque }} {{ $v->modele }} ({{ $v->proprietaire }})
                </option>
                @endforeach
            </select>
            @error('vehicule_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Place (libres uniquement)</label>
            <select name="place_id" required>
                <option value="">-- Sélectionner une place --</option>
                @foreach($places as $p)
                <option value="{{ $p->id }}" {{ old('place_id') == $p->id ? 'selected' : '' }}>
                    {{ $p->numero }} — {{ ucfirst($p->type) }} — {{ number_format($p->tarif_heure, 2) }} DT/h
                </option>
                @endforeach
            </select>
            @error('place_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:14px;margin-bottom:18px;">
            <p style="font-size:13px;color:var(--muted);">
                🕐 L'heure d'entrée sera enregistrée automatiquement : <strong style="color:var(--text);">{{ now()->format('d/m/Y à H:i') }}</strong>
            </p>
        </div>

        <button type="submit" class="btn btn-primary">✓ Enregistrer l'entrée</button>
    </form>
    @endif
</div>
@endsection
