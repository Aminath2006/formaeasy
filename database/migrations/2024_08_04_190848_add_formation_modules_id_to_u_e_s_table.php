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
        Schema::table('u_e_s', function (Blueprint $table) {
            $table-> unsignedBigInteger('formation_modules_id')->nullable();
            $table->foreign('formation_modules_id')->references('id')->on('formation_module')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('u_e_s', function (Blueprint $table) {
            //
        });
    }
};
