<?php

use App\Models\Property;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Crée la table qui stockera les images des biens.
        Schema::create('property_pictures', function (Blueprint $table) {

            $table->id();

            // Relie chaque image à un bien immobilier.
            $table->foreignIdFor(Property::class)
                ->constrained()
                ->cascadeOnDelete();

            // Stocke le chemin de l'image dans le stockage Laravel.
            $table->string('path');

            // Permet de définir l'ordre d'affichage des images.
            $table->unsignedInteger('position')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Supprime la table si la migration est annulée.
        Schema::dropIfExists('property_pictures');
    }
};