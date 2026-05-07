<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicule_id',
        'place_id',
        'heure_entree',
        'heure_sortie',
        'montant',
        'statut',
    ];

    protected $casts = [
        'heure_entree' => 'datetime',
        'heure_sortie' => 'datetime',
    ];

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }

    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    /**
     * Calcule la durée en heures (arrondie au supérieur)
     */
    public function getDureeHeuresAttribute(): float
    {
        $sortie = $this->heure_sortie ?? Carbon::now();
        return ceil($this->heure_entree->diffInMinutes($sortie) / 60);
    }

    /**
     * Calcule le montant à payer
     */
    public function calculerMontant(): float
    {
        return $this->duree_heures * $this->place->tarif_heure;
    }
}
