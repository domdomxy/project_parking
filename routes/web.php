<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Redirection de la racine vers le dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Routes protégées par l'authentification Breeze
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Places
    Route::resource('places', PlaceController::class)->except(['show']);

    // CRUD Véhicules
    Route::resource('vehicules', VehiculeController::class)->except(['show']);

    // CRUD Réservations + checkout
    Route::resource('reservations', ReservationController::class)->except(['show', 'edit', 'update']);
    Route::post('/reservations/{reservation}/checkout', [ReservationController::class, 'checkout'])
         ->name('reservations.checkout');
});

// Routes d'authentification Breeze (login, register, etc.)
require __DIR__.'/auth.php';
