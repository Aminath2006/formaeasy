<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUpdateByToComptabilitesTable extends Migration
{
    public function up()
    {
        Schema::table('comptabilites', function (Blueprint $table) {
            $table->unsignedBigInteger('update_by')->nullable();
            $table->foreign('update_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('comptabilites', function (Blueprint $table) {
            $table->dropForeign(['update_by']);
            $table->dropColumn('update_by');
        });
    }
}
