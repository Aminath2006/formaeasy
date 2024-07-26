<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UESSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ues = [
            ['nom' => 'UE 1'],
            ['nom' => 'UE 2'],
            ['nom' => 'UE 3'],
            // Ajoutez plus d'entrées si nécessaire
        ];

        // Insertion des données dans la table u_e_s
        DB::table('u_e_s')->insert($ues);
    }
}
