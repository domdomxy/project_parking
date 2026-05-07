<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    public function index()
    {
        $vehicules = Vehicule::orderBy('created_at', 'desc')->paginate(10);
        return view('vehicles.index', compact('vehicules'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'immatriculation' => 'required|unique:vehicules|max:20',
            'marque'          => 'required|max:50',
            'modele'          => 'required|max:50',
            'type'            => 'required|in:voiture,moto,camion',
            'proprietaire'    => 'required|max:100',
            'telephone'       => 'nullable|max:20',
        ]);

        Vehicule::create($request->only(
            'immatriculation', 'marque', 'modele', 'type', 'proprietaire', 'telephone'
        ));

        return redirect()->route('vehicules.index')
                         ->with('success', 'Véhicule enregistré !');
    }

    public function edit(Vehicule $vehicule)
    {
        return view('vehicles.edit', compact('vehicule'));
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        $request->validate([
            'immatriculation' => 'required|max:20|unique:vehicules,immatriculation,' . $vehicule->id,
            'marque'          => 'required|max:50',
            'modele'          => 'required|max:50',
            'type'            => 'required|in:voiture,moto,camion',
            'proprietaire'    => 'required|max:100',
            'telephone'       => 'nullable|max:20',
        ]);

        $vehicule->update($request->only(
            'immatriculation', 'marque', 'modele', 'type', 'proprietaire', 'telephone'
        ));

        return redirect()->route('vehicules.index')
                         ->with('success', 'Véhicule mis à jour !');
    }

    public function destroy(Vehicule $vehicule)
    {
        if ($vehicule->reservationActive) {
            return back()->with('error', 'Ce véhicule est actuellement garé !');
        }
        $vehicule->delete();
        return redirect()->route('vehicules.index')
                         ->with('success', 'Véhicule supprimé.');
    }
}
