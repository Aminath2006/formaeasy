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
        Schema::create('formation_module_cour_u_e_s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formation_module_cours_id')->constrained('formation_module_cours')->onDelete('cascade');
            $table->foreignId('UE_id')->constrained('u_e_s')->onDelete('cascade');
            $table->unsignedBigInteger('insert_by')->nullable();
            $table->foreign('insert_by')->references('id')->on('users')->onDelete('set null');
            $table->unsignedBigInteger('update_by')->nullable();
            $table->foreign('update_by')->references('id')->on('users')->onDelete('set null');
            $table->boolean('cloture')->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formation_module_cour_u_e_s');
    }
};
