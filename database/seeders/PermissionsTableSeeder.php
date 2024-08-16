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
            'etudiant'
            // Permissions spécifiques aux étudiants, si besoin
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
            'personnel',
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
            'admin',
        ];

        // Assignation des permissions pour chaque rôle

        // SuperAdmin
        $all_permissions = array_merge($admin_permissions, $personnel_permissions, $etudiant_permissions, $permissions_together);
        foreach ($all_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 1, // SuperAdmin
                'permission_id' => $permissio->id,
            ]);
        }

        // Admin
        $admin_full_permissions = array_merge($admin_permissions, $permissions_together);
        foreach ($admin_full_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 2, // Admin
                'permission_id' => $permissio->id,
            ]);
        }

        // Personnel
        $personnel_full_permissions = array_merge($personnel_permissions, $permissions_together);
        foreach ($personnel_full_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 4, // Personnel
                'permission_id' => $permissio->id,
            ]);
        }

        // Etudiant
        foreach ($etudiant_permissions as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 3, // Etudiant
                'permission_id' => $permissio->id,
            ]);
        }

        // Permissions communes
        foreach ($permissions_together as $permission) {
            $permissio = Permission::firstOrCreate(['name' => $permission]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 3, // Etudiant
                'permission_id' => $permissio->id,
            ]);

            DB::table('role_has_permissions')->insert([
                'role_id' => 4, // Personnel
                'permission_id' => $permissio->id,
            ]);
        }
    }
}
