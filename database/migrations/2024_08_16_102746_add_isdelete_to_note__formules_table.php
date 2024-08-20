<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToNoteFormulesTable extends Migration
{
    public function up()
    {
        Schema::table('note__formules', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('note__formules', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
