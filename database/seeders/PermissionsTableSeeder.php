<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'ajouter-formation',
            'modifier-formation',
            'supprimer-formation',
            'ajouter-module',
            'modifier-module',
            'supprimer-module',
            'ajouter-utilisateur',
            'modifier-utilisateur',
            'supprimer-utilisateur',
            'ajouter-cours',
            'modifier-cours',
            'supprimer-cours',
            'ajouter-personnel',
            'modifier-personnel',
            'supprimer-personnel',
            'ajouter-etudiant',
            'modifier-etudiant',
            'supprimer-etudiant',
            'ajouter-bulletin',
            'modifier-bulletin',
            'supprimer-bulletin',
            'ajouter-ue',
            'modifier-ue',
            'supprimer-ue',
            'ajouter-plannification',
            'modifier-plannification',
            'supprimer-plannification',
            'ajouter-note',
            'ajouter-ressource',
            'modifier-ressource',
            'supprimer-ressource',
            'ajouter-salle',
            'supprimer-salle',
            'modifier-salle',
            'supprimer-salle',
            'ajouter-critere',
            'modifier-critere',
            'supprimer-critere',
            'ajouter-emploie-du-temps',
            'modifier-emploie-du-temps',
            'supprimer-emploie-du-temps',
            'voir-emploie-du-temps',
            'voir-presence',
            'customizer',
            'emarger',
            'epreuve',
            'fichier',
            'paiement',
            'comptabiliter',
            'certification',
            'bulletin',
            'critere',
            'emargement',
            'ajouter-presence',


        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
