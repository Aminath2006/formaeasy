<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToModelHasPermissionsTable extends Migration
{
    public function up()
    {
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
