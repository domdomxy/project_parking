<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicule extends Model
{
    use HasFactory;

    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'type',
        'proprietaire',
        'telephone',
    ];

    /**
     * Un véhicule peut avoir plusieurs réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Réservation en cours pour ce véhicule
     */
    public function reservationActive()
    {
        return $this->hasOne(Reservation::class)->where('statut', 'en_cours');
    }
}
