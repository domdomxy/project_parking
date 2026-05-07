@extends('layouts.app')
@section('title', 'Nouveau véhicule')

@section('content')
<div class="page-header">
    <h2>🚗 Nouveau Véhicule</h2>
    <a href="{{ route('vehicules.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('vehicules.store') }}">
        @csrf

        <div class="form-group">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation" value="{{ old('immatriculation') }}"
                   placeholder="ex: 123 TUN 5678" required>
            @error('immatriculation') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Marque</label>
                <input type="text" name="marque" value="{{ old('marque') }}" placeholder="Toyota, Peugeot..." required>
                @error('marque') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Modèle</label>
                <input type="text" name="modele" value="{{ old('modele') }}" placeholder="Corolla, 308..." required>
                @error('modele') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Type</label>
            <select name="type" required>
                <option value="">-- Choisir --</option>
                <option value="voiture" {{ old('type') === 'voiture' ? 'selected' : '' }}>🚗 Voiture</option>
                <option value="moto"    {{ old('type') === 'moto'    ? 'selected' : '' }}>🏍 Moto</option>
                <option value="camion"  {{ old('type') === 'camion'  ? 'selected' : '' }}>🚛 Camion</option>
            </select>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Nom du propriétaire</label>
                <input type="text" name="proprietaire" value="{{ old('proprietaire') }}" required>
                @error('proprietaire') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="+216 XX XXX XXX">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le véhicule</button>
    </form>
</div>
@endsection
