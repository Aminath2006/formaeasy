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
        Schema::table('plannifications', function (Blueprint $table) {
            $table->unsignedBigInteger('sous_plannification_id')->after('nom')->nullable();
            $table->foreign('sous_plannification_id')->references('id')->on('plannifications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plannifications', function (Blueprint $table) {
            //
        });
    }
};
