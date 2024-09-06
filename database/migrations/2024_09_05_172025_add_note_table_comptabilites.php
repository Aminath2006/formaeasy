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
        Schema::table('comptabilites', function (Blueprint $table) {
            $table->unsignedBigInteger('reduction_id')->nullable();
            $table->foreign('reduction_id')->references('id')->on('reductions')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comptabilites', function (Blueprint $table) {
            //
        });
    }
};
