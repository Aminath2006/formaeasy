<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToDetailsComptabilitersTable extends Migration
{
    public function up()
    {
        Schema::table('details_comptabiliters', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('details_comptabiliters', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
