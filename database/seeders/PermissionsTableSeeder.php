<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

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
            'etudiant',
            // Additional student-specific permissions can go here.
        ];

        $personnel_permissions = [
            'emarger', 'epreuve', 'fichier', 'ajouter-note', 'voir-presence',
            'emargement', 'ajouter-presence', 'paiement', 'upload-fichier',
        ];

        $admin_permissions = [
            'ajouter-formation', 'modifier-formation', 'supprimer-formation',
            'ajouter-module', 'modifier-module', 'supprimer-module',
            'ajouter-utilisateur', 'modifier-utilisateur', 'supprimer-utilisateur',
            'ajouter-critere', 'modifier-critere', 'supprimer-critere',
            'ajouter-ressource', 'modifier-ressource', 'supprimer-ressource',
            'ajouter-salle', 'modifier-salle', 'supprimer-salle',
            'ajouter-emploie-du-temps', 'modifier-emploie-du-temps', 'supprimer-emploie-du-temps',
            'ajouter-cours', 'modifier-cours', 'supprimer-cours',
            'ajouter-personnel', 'modifier-personnel', 'supprimer-personnel',
            'ajouter-etudiant', 'modifier-etudiant', 'supprimer-etudiant',
            'ajouter-bulletin', 'modifier-bulletin', 'supprimer-bulletin',
            'ajouter-ue', 'modifier-ue', 'supprimer-ue',
            'ajouter-plannification', 'modifier-plannification', 'supprimer-plannification',
            'customizer', 'certification', 'bulletin', 'critere', 'comptabiliter','create-fichier',
        ];

        // $secretaire_permissions = [

        // ];

        // Create permissions
        $all_permissions = array_merge($admin_permissions, $personnel_permissions, $etudiant_permissions, $permissions_together);
        foreach ($all_permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles using role model
        $superAdmin = Role::findById(1); // SuperAdmin
        $admin = Role::findById(2); // Admin
        $etudiant = Role::findById(3); // Etudiant
        $personnel = Role::findById(4); // Personnel
        // $secretaire = Role::findByName(5); // Sécretaire

        // SuperAdmin gets all permissions
        $superAdmin->syncPermissions($all_permissions);

        // Admin gets admin-specific permissions and common permissions
        $admin->syncPermissions(array_merge($admin_permissions, $permissions_together));

        // Personnel gets personnel-specific permissions and common permissions
        $personnel->syncPermissions(array_merge($personnel_permissions, $permissions_together));

        // Etudiant gets student-specific permissions
        $etudiant->syncPermissions($etudiant_permissions);

         // Sécretaire gets secrétaire-specific permissions and common permissions
        //  $secretaire->syncPermissi   ons(array_merge($secretaire_permissions, $permissions_together));

        // Both personnel and etudiant get shared permissions
        $etudiant->givePermissionTo($permissions_together);
        $personnel->givePermissionTo($permissions_together);
    }
}
