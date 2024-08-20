<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToNotesetudiantsTable extends Migration
{
    public function up()
    {
        Schema::table('notesetudiants', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('notesetudiants', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
