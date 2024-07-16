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
        Schema::create('notesetudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnels_id')->constrained()->onDelete('cascade');
            $table->foreignId('formations_id')->constrained()->onDelete('cascade');
            $table->foreignId('modules_id')->constrained()->onDelete('cascade');
            $table->foreignId('cours_id')->constrained()->onDelete('cascade');
            $table->foreignId('etudiants_id')->constrained()->onDelete('cascade');
            $table->foreignId('note__formules_id')->constrained()->onDelete('cascade');
            $table->integer('note');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notesetudiants');
    }
};
