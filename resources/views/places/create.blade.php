@extends('layouts.app')
@section('title', 'Nouvelle place')

@section('content')
<div class="page-header">
    <h2>🅿 Nouvelle Place</h2>
    <a href="{{ route('places.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:500px;">
    <form method="POST" action="{{ route('places.store') }}">
        @csrf

        <div class="form-group">
            <label>Numéro de place</label>
            <input type="text" name="numero" value="{{ old('numero') }}"
                   placeholder="ex: A1, B3, C12" required>
            @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Type de véhicule accepté</label>
            <select name="type" required>
                <option value="">-- Choisir --</option>
                <option value="voiture" {{ old('type') === 'voiture' ? 'selected' : '' }}>🚗 Voiture</option>
                <option value="moto"    {{ old('type') === 'moto'    ? 'selected' : '' }}>🏍 Moto</option>
                <option value="camion"  {{ old('type') === 'camion'  ? 'selected' : '' }}>🚛 Camion</option>
            </select>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Tarif à l'heure (DT)</label>
            <input type="number" name="tarif_heure" value="{{ old('tarif_heure', '2.00') }}"
                   step="0.25" min="0" required>
            @error('tarif_heure') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Ajouter la place</button>
    </form>
</div>
@endsection
