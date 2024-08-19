<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToValidationUeEtudiantsTable extends Migration
{
    public function up()
    {
        Schema::table('validation_ue_etudiants', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('validation_ue_etudiants', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
