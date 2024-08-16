<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsdeleteToPayerParTranchesTable extends Migration
{
    public function up()
    {
        Schema::table('payer_par_tranches', function (Blueprint $table) {
            $table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('payer_par_tranches', function (Blueprint $table) {
            $table->dropColumn('isdelete');
        });
    }
}
