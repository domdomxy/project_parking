<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();        // ex: A1, B3
            $table->enum('type', ['voiture', 'moto', 'camion']);
            $table->enum('statut', ['libre', 'occupee'])->default('libre');
            $table->decimal('tarif_heure', 8, 2);      // prix par heure en DT
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
