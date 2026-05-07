<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Place;
use App\Models\Vehicule;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin de démo
        User::firstOrCreate(
            ['email' => 'admin@parking.tn'],
            [
                'name'     => 'Administrateur',
                'password' => Hash::make('password'),
            ]
        );

        // Créer des places de parking
        $places = [
            ['numero' => 'A1', 'type' => 'voiture', 'tarif_heure' => 2.00],
            ['numero' => 'A2', 'type' => 'voiture', 'tarif_heure' => 2.00],
            ['numero' => 'A3', 'type' => 'voiture', 'tarif_heure' => 2.00],
            ['numero' => 'B1', 'type' => 'moto',    'tarif_heure' => 1.00],
            ['numero' => 'B2', 'type' => 'moto',    'tarif_heure' => 1.00],
            ['numero' => 'C1', 'type' => 'camion',  'tarif_heure' => 4.50],
            ['numero' => 'C2', 'type' => 'camion',  'tarif_heure' => 4.50],
        ];

        foreach ($places as $place) {
            Place::firstOrCreate(['numero' => $place['numero']], $place);
        }

        // Créer quelques véhicules de démo
        $vehicules = [
            ['immatriculation' => '123 TUN 5678', 'marque' => 'Toyota',  'modele' => 'Corolla',  'type' => 'voiture', 'proprietaire' => 'Ahmed Ben Ali',    'telephone' => '+216 20 123 456'],
            ['immatriculation' => '456 SFA 1234', 'marque' => 'Peugeot', 'modele' => '308',      'type' => 'voiture', 'proprietaire' => 'Fatima Trabelsi',   'telephone' => '+216 55 789 012'],
            ['immatriculation' => '789 BIZ 9012', 'marque' => 'Honda',   'modele' => 'CB500',    'type' => 'moto',    'proprietaire' => 'Mohamed Sahli',     'telephone' => null],
            ['immatriculation' => '321 GBS 3456', 'marque' => 'Renault', 'modele' => 'Master',   'type' => 'camion',  'proprietaire' => 'Transport Ghazala',  'telephone' => '+216 71 456 789'],
        ];

        foreach ($vehicules as $v) {
            Vehicule::firstOrCreate(['immatriculation' => $v['immatriculation']], $v);
        }
    }
}
