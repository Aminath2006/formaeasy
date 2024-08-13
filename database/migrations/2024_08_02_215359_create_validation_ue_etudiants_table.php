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
        Schema::create('validation_ue_etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('UE_id')->constrained('u_e_s')->onDelete('cascade');
            $table->foreignId('formation_module_id')->constrained('formation_module')->onDelete('cascade');
            $table->string('etat');
            $table->foreignId('etudiants_id')->constrained()->onDelete('cascade');
            $table->foreignId('bulletins_id')->constrained('bulletins')->onDelete('cascade');
            $table->foreignId('note__formules_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('insert_by')->nullable();
            $table->foreign('insert_by')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('update_by')->nullable();
            $table->foreign('update_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validation_ue_etudiants');
    }
};
