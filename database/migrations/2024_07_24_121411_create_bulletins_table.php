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
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->foreignId('formations_id')->constrained('formations')->onDelete('cascade');
            $table->foreignId('plannifications_id')->nullable()->constrained('plannifications')->onDelete('cascade');
            $table->boolean('critere_de_validation_formations_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
