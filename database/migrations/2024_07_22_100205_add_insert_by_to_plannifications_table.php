<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInsertByToPlannificationsTable extends Migration
{
    public function up()
    {
        Schema::table('plannifications', function (Blueprint $table) {
            $table->unsignedBigInteger('insert_by')->nullable();
            $table->foreign('insert_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('plannifications', function (Blueprint $table) {
            $table->dropForeign(['insert_by']);
            $table->dropColumn('insert_by');
        });
    }
}
