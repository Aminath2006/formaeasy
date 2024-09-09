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

        $superAdmin_permissions = [
            'ajouter-utilisateur', 'modifier-utilisateur', 'supprimer-utilisateur',
            'ajouter-critere', 'modifier-critere', 'supprimer-critere',
            'ajouter-salle', 'modifier-salle', 'supprimer-salle',
            'ajouter-personnel', 'modifier-personnel', 'supprimer-personnel',
            'ajouter-bulletin', 'modifier-bulletin', 'supprimer-bulletin',
            'customizer', 'certification', 'bulletin', 'critere', 'depense', 'create-fichier',
            'ajouter-roles', 'affecter-roles',
        ];

        $etudiant_permissions = [
            'etudiant',
        ];

        $personnel_permissions = [
            'epreuve', 'fichier', 'ajouter-note', 'ajouter-presence', 'voir-presence',
            'voir-emargement', 'voir-paiement', 'upload-fichier',
        ];

        $admin_permissions = [
            'admin',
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
            'customizer', 'certification', 'bulletin', 'critere', 'depense', 'create-fichier',
            'filtre-par-personne-depense', 'filtre-par-personne-scolarite', 'reduction','ajouter-emargement','voir-emargement',
            'point-de-la-journee', 'point-de-la-journee-scolarite', 'point-de-la-journeee-depense','voir-presence'
        ];

        $secretaire_permissions = [
            'ajouter-plannification', 'modifier-plannification', 'supprimer-plannification',
            'ajouter-emploie-du-temps', 'modifier-emploie-du-temps', 'supprimer-emploie-du-temps',
            'ajouter-etudiant', 'modifier-etudiant', 'supprimer-etudiant',
            'ajouter-ressource', 'modifier-ressource', 'supprimer-ressource',
            'ajouter-emargement','voir-emargement', 'voir-presence',
        ];

        $comptable_permissions = [
            'ajouter-ressource', 'modifier-ressource', 'supprimer-ressource',
            'point-journalier-scolarite', 'point-journalier-depense', 'depense',
            'ajouter-paiement','voir-emargement',
        ];

        // Créer les permissions
        $all_permissions = array_merge(
            $admin_permissions,
            $personnel_permissions,
            $etudiant_permissions,
            $permissions_together
        );

        foreach ($all_permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Attribution des permissions aux rôles
        $superAdmin = Role::findById(1); // SuperAdmin
        $admin = Role::findById(2); // Admin
        $etudiant = Role::findById(3); // Etudiant
        $personnel = Role::findById(4); // Personnel
        $secretaire = Role::findById(5); // Sécretaire
        $comptable = Role::findById(6); // Comptable

        // SuperAdmin reçoit toutes les permissions
        $superAdmin->syncPermissions($superAdmin_permissions, $permissions_together);

        // Admin reçoit les permissions spécifiques à l'admin et les permissions communes
        $admin->syncPermissions(array_merge($admin_permissions, $permissions_together));

        // Personnel reçoit les permissions spécifiques au personnel et les permissions communes
        $personnel->syncPermissions(array_merge($personnel_permissions, $permissions_together));

        // Etudiant reçoit les permissions spécifiques aux étudiants
        $etudiant->syncPermissions($etudiant_permissions);

        // Secrétaire reçoit les permissions spécifiques au secrétaire et les permissions communes
        $secretaire->syncPermissions(array_merge($secretaire_permissions, $permissions_together));

        // Comptable reçoit les permissions spécifiques au comptable
        $comptable->syncPermissions($comptable_permissions);

        // Les rôles "Personnel" et "Etudiant" obtiennent les permissions communes
        $etudiant->givePermissionTo($permissions_together);
        $personnel->givePermissionTo($permissions_together);
    }
}
