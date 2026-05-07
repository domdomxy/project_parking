@extends('layouts.app')
@section('title', 'Modifier la place')

@section('content')
<div class="page-header">
    <h2>✏ Modifier la Place {{ $place->numero }}</h2>
    <a href="{{ route('places.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:500px;">
    <form method="POST" action="{{ route('places.update', $place) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Numéro de place</label>
            <input type="text" name="numero" value="{{ old('numero', $place->numero) }}" required>
            @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Type</label>
            <select name="type" required>
                <option value="voiture" {{ $place->type === 'voiture' ? 'selected' : '' }}>🚗 Voiture</option>
                <option value="moto"    {{ $place->type === 'moto'    ? 'selected' : '' }}>🏍 Moto</option>
                <option value="camion"  {{ $place->type === 'camion'  ? 'selected' : '' }}>🚛 Camion</option>
            </select>
        </div>

        <div class="form-group">
            <label>Statut</label>
            <select name="statut" required>
                <option value="libre"   {{ $place->statut === 'libre'   ? 'selected' : '' }}>Libre</option>
                <option value="occupee" {{ $place->statut === 'occupee' ? 'selected' : '' }}>Occupée</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tarif à l'heure (DT)</label>
            <input type="number" name="tarif_heure" value="{{ old('tarif_heure', $place->tarif_heure) }}"
                   step="0.25" min="0" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
