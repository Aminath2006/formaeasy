<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToDetailsEmploiDuTempsTable extends Migration
{
    public function up()
    {
        Schema::table('details_emploi_du_temps', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('details_emploi_du_temps', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
