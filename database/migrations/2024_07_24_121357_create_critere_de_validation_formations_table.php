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
        Schema::create('critere_de_validation_formations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formations_id')->constrained('formations')->onDelete('cascade');
            $table->integer('moyenne');
            $table->string('formaule');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('critere_de_validation_formations');
    }
};
