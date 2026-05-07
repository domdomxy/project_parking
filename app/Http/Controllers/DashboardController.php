<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Vehicule;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_places'      => Place::count(),
            'places_libres'     => Place::where('statut', 'libre')->count(),
            'places_occupees'   => Place::where('statut', 'occupee')->count(),
            'total_vehicules'   => Vehicule::count(),
            'reservations_actives' => Reservation::where('statut', 'en_cours')->count(),
            'recette_du_jour'   => Reservation::where('statut', 'terminee')
                                    ->whereDate('heure_sortie', today())
                                    ->sum('montant'),
        ];

        $reservations_recentes = Reservation::with(['vehicule', 'place'])
                                    ->where('statut', 'en_cours')
                                    ->orderBy('heure_entree', 'desc')
                                    ->take(5)
                                    ->get();

        return view('dashboard', compact('stats', 'reservations_recentes'));
    }
}
