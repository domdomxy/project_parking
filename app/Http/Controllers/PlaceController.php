<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    // LIRE toutes les places
    public function index()
    {
        $places = Place::orderBy('numero')->paginate(10);
        return view('places.index', compact('places'));
    }

    // Formulaire de création
    public function create()
    {
        return view('places.create');
    }

    // CRÉER une place
    public function store(Request $request)
    {
        $request->validate([
            'numero'      => 'required|unique:places|max:10',
            'type'        => 'required|in:voiture,moto,camion',
            'tarif_heure' => 'required|numeric|min:0',
        ]);

        Place::create($request->only('numero', 'type', 'tarif_heure'));

        return redirect()->route('places.index')
                         ->with('success', 'Place ajoutée avec succès !');
    }

    // Formulaire d'édition
    public function edit(Place $place)
    {
        return view('places.edit', compact('place'));
    }

    // METTRE À JOUR une place
    public function update(Request $request, Place $place)
    {
        $request->validate([
            'numero'      => 'required|max:10|unique:places,numero,' . $place->id,
            'type'        => 'required|in:voiture,moto,camion',
            'tarif_heure' => 'required|numeric|min:0',
            'statut'      => 'required|in:libre,occupee',
        ]);

        $place->update($request->only('numero', 'type', 'tarif_heure', 'statut'));

        return redirect()->route('places.index')
                         ->with('success', 'Place mise à jour !');
    }

    // SUPPRIMER une place
    public function destroy(Place $place)
    {
        if ($place->reservations()->where('statut', 'en_cours')->exists()) {
            return back()->with('error', 'Impossible de supprimer une place occupée !');
        }
        $place->delete();
        return redirect()->route('places.index')
                         ->with('success', 'Place supprimée.');
    }
}
