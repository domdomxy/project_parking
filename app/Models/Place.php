<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'type',
        'statut',
        'tarif_heure',
    ];

    /**
     * Une place peut avoir plusieurs réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Retourne la réservation en cours pour cette place
     */
    public function reservationActive()
    {
        return $this->hasOne(Reservation::class)->where('statut', 'en_cours');
    }

    public function isLibre(): bool
    {
        return $this->statut === 'libre';
    }
}
