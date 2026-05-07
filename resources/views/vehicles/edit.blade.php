@extends('layouts.app')
@section('title', 'Modifier le véhicule')

@section('content')
<div class="page-header">
    <h2>✏ Modifier : {{ $vehicule->immatriculation }}</h2>
    <a href="{{ route('vehicules.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('vehicules.update', $vehicule) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}" required>
            @error('immatriculation') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Marque</label>
                <input type="text" name="marque" value="{{ old('marque', $vehicule->marque) }}" required>
            </div>
            <div class="form-group">
                <label>Modèle</label>
                <input type="text" name="modele" value="{{ old('modele', $vehicule->modele) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Type</label>
            <select name="type" required>
                <option value="voiture" {{ $vehicule->type === 'voiture' ? 'selected' : '' }}>🚗 Voiture</option>
                <option value="moto"    {{ $vehicule->type === 'moto'    ? 'selected' : '' }}>🏍 Moto</option>
                <option value="camion"  {{ $vehicule->type === 'camion'  ? 'selected' : '' }}>🚛 Camion</option>
            </select>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Propriétaire</label>
                <input type="text" name="proprietaire" value="{{ old('proprietaire', $vehicule->proprietaire) }}" required>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone', $vehicule->telephone) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
