<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('descriptions')->insert([
            'description' => 'HougniLab transcende la simple gestion de formation. Chaque interaction me laisse enrichi et inspiré par l\'attention portée aux détails . C\'est bien plus qu\'une plateforme; c\'est un partenaire de formation qui m\'encourage à chaque étape . ',
        ]);

        DB::table('descriptions')->insert([
            'description' => 'HougniLab se distingue par son engagement envers une formation d\'excellence. Chaque module est conçu avec précision, offrant une expérience captivante et enrichissante à chaque connexion.',
        ]);

        DB::table('descriptions')->insert([
            'description' => 'Utiliser HougniLab pour mes formations a été une révélation. Il simplifie la logistique tout en élevant l\'expérience d\customize\'apprentissage à un niveau supérieur, soutenu par une équipe dévouée.',
        ]);

    }
}
index.blade
