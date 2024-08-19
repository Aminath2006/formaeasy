<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToFormationModuleCoursPersonnelsTable extends Migration
{
    public function up()
    {
        Schema::table('formation_module_cours_personnels', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('formation_module_cours_personnels', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
