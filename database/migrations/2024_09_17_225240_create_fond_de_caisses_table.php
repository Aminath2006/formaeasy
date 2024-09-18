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
        Schema::create('fond_de_caisses', function (Blueprint $table) {
            $table->id();
            $table->integer('fond_de_caisses')->nullable();
            $table->integer('totale_caisses')->nullable();
            $table->boolean('fermer_caisses')->nullable()->default(false);
            $table->unsignedBigInteger('insert_by')->nullable();
            $table->foreign('insert_by')->references('id')->on('users')->onDelete('set null');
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
        Schema::dropIfExists('fond_de_caisses');
    }
};
