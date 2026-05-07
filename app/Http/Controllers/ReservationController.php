<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Place;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['vehicule', 'place'])
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        // Seulement les places libres
        $places    = Place::where('statut', 'libre')->orderBy('numero')->get();
        $vehicules = Vehicule::orderBy('immatriculation')->get();
        return view('reservations.create', compact('places', 'vehicules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'place_id'    => 'required|exists:places,id',
        ]);

        $place = Place::findOrFail($request->place_id);

        if ($place->statut === 'occupee') {
            return back()->with('error', 'Cette place est déjà occupée !');
        }

        // Créer la réservation
        Reservation::create([
            'vehicule_id'  => $request->vehicule_id,
            'place_id'     => $request->place_id,
            'heure_entree' => Carbon::now(),
            'statut'       => 'en_cours',
        ]);

        // Marquer la place comme occupée
        $place->update(['statut' => 'occupee']);

        return redirect()->route('reservations.index')
                         ->with('success', 'Entrée enregistrée !');
    }

    /**
     * Enregistrer la sortie du véhicule et calculer le montant
     */
    public function checkout(Reservation $reservation)
    {
        if ($reservation->statut === 'terminee') {
            return back()->with('error', 'Cette réservation est déjà terminée.');
        }

        $heureSortie = Carbon::now();
        $montant     = $reservation->calculerMontant();

        // Mettre à jour la réservation
        $reservation->update([
            'heure_sortie' => $heureSortie,
            'montant'      => $montant,
            'statut'       => 'terminee',
        ]);

        // Libérer la place
        $reservation->place->update(['statut' => 'libre']);

        return redirect()->route('reservations.index')
                         ->with('success', "Sortie enregistrée. Montant : {$montant} DT");
    }

    public function destroy(Reservation $reservation)
    {
        // Si en cours, libérer la place
        if ($reservation->statut === 'en_cours') {
            $reservation->place->update(['statut' => 'libre']);
        }
        $reservation->delete();
        return redirect()->route('reservations.index')
                         ->with('success', 'Réservation supprimée.');
    }
}
