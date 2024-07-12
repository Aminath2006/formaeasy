<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('details_emploi_du_temps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emploi_du_temps_id')->constrained('emploi_du_temps');
            $table->string('heure');
            $table->foreignId('jours_id')->constrained('jours');
            $table->foreignId('cours_id')->constrained('cours');
            $table->foreignId('salle_id')->constrained('salles');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('details_emploi_du_temps');
    }
};
