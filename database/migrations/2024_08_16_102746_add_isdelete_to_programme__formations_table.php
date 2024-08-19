<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToProgrammeFormationsTable extends Migration
{
    public function up()
    {
        Schema::table('programme__formations', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('programme__formations', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
