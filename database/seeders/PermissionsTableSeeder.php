<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use function Laravel\Prompts\table;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions_together = [
            'voir-emploie-du-temps',
        ];

        $etudiant_permissions = [
            // 'voir-emploie-du-temps',
        ];

        $personnel_permissions = [
            'emarger',
            'epreuve',
            'fichier',
            'ajouter-note',
            'voir-presence',
            'emargement',
            'ajouter-presence',
            'paiement',
        ];

        $admin_permissions = [
            'ajouter-formation',
            'modifier-formation',
            'supprimer-formation',
            'ajouter-module',
            'modifier-module',
            'supprimer-module',
            'ajouter-utilisateur',
            'modifier-utilisateur',
            'supprimer-utilisateur',
            'ajouter-critere',
            'modifier-critere',
            'supprimer-critere',
            'ajouter-ressource',
            'modifier-ressource',
            'supprimer-ressource',
            'ajouter-salle',
            'modifier-salle',
            'supprimer-salle',
            'ajouter-emploie-du-temps',
            'modifier-emploie-du-temps',
            'supprimer-emploie-du-temps',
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
            'customizer',
            'certification',
            'bulletin',
            'critere',
            'comptabiliter',
        ];

        foreach ($etudiant_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 1,
                'permission_id' => $permissio->id,
            ]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 2,
                'permission_id' => $permissio->id,
            ]);
        }

        foreach ($personnel_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 1,
                'permission_id' => $permissio->id,
            ]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 3,
                'permission_id' => $permissio->id,
            ]);
        }

        foreach ($admin_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 1,
                'permission_id' => $permissio->id,
            ]);
        }

        foreach ($permissions_together as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 1,
                'permission_id' => $permissio->id,
            ]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 2,
                'permission_id' => $permissio->id,
            ]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 3,
                'permission_id' => $permissio->id,
            ]);
        }
    }
}
