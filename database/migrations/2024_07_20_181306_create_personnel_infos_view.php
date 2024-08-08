<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreatePersonnelInfosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('
            CREATE OR REPLACE VIEW personnel_infos AS
            SELECT
                p.id AS personnel_id,
                fmp.id AS formation_module_cours_personnel_id,
                fmc.id AS formation_module_cours_id,
                fm.id AS formation_module_id,
                fo.id AS formation_id,
                fo.nom AS formation_nom,
                m.id AS module_id,
                m.nom AS module_nom,
                c.id AS cours_id,
                c.nom AS cours_nom
            FROM personnels p
            JOIN formation_module_cours_personnels fmp ON p.id = fmp.personnels_id
            JOIN formation_module_cours fmc ON fmp.form_mod_cours_id = fmc.id
            JOIN formation_module fm ON fmc.formation_module_id = fm.id
            JOIN formations fo ON fm.formation_id = fo.id
            JOIN modules m ON fm.module_id = m.id
            JOIN cours c ON fmc.cours_id = c.id'
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS personnel_infos');
    }
}
