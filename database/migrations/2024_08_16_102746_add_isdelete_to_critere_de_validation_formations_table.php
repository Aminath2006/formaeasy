<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToCritereDeValidationFormationsTable extends Migration
{
    public function up()
    {
        Schema::table('critere_de_validation_formations', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('critere_de_validation_formations', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
