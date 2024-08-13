<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('formations', function (Blueprint $table) {
            $table->boolean('cloture')->default('0');
            $table->boolean('active')->default('1')->after('cloture');
        });
        Schema::table('formation_module', function (Blueprint $table) {
            $table->boolean('cloture')->default('0');
        });
        Schema::table('formation_module_cours', function (Blueprint $table) {
            $table->boolean('cloture')->default('0');
        });
        Schema::table('formation_module_cours_personnels', function (Blueprint $table) {
            $table->boolean('cloture')->default('0');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formation', function (Blueprint $table) {
            //
        });
    }
};
