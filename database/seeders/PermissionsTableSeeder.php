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
            'ajouter-personnel', 'modifier-personnel', 'supprimer-personnel',
            'customizer','upload-fichier','fichier',
            'affecter-roles', 'ajouter-roles','admin','gestion-role','critere','formule','parametres',
            'utilisateur','ajouter-utilisateur-personnel','liste-utilisateur',
            'liste-utilisateur-personnel'
        ];

        $etudiant_permissions = [
            'etudiant'
        ];

        $personnel_permissions = [
            'epreuve', 'fichier', 'gestion-note-enseignant', 'ajouter-presence', 'voir-presence',
            'voir-emargement', 'voir-paiement', 'upload-fichier','note','upload-epreuve','mes-emargements','emarger',
            'paiement-en-attente','paiement','liste-paiement'
        ];

        $admin_permissions = [
            'admin','upload-fichier','parametres','utilisateur','ajouter-utilisateur-personnel','ajouter-utilisateur-etudiant','liste-utilisateur',
            'liste-utilisateur-personnel', 'liste-utilisateur-etudiant',
            'ajouter-formation', 'modifier-formation', 'supprimer-formation',
            'ajouter-module', 'modifier-module', 'supprimer-module',
            'ajouter-utilisateur', 'modifier-utilisateur', 'supprimer-utilisateur',
            'ajouter-critere', 'modifier-critere', 'supprimer-critere',
            'ajouter-depense', 'modifier-depense', 'supprimer-depense',
            'ajouter-salle', 'modifier-salle', 'supprimer-salle',
            'ajouter-emploie-du-temps', 'modifier-emploie-du-temps', 'supprimer-emploie-du-temps',
            'ajouter-cours', 'modifier-cours', 'supprimer-cours',
            'ajouter-personnel', 'modifier-personnel', 'supprimer-personnel',
            'ajouter-etudiant', 'modifier-etudiant', 'supprimer-etudiant',
            'ajouter-bulletin', 'modifier-bulletin', 'supprimer-bulletin',
            'ajouter-ue', 'modifier-ue', 'supprimer-ue', 'gestion-note',
            'ajouter-plannification', 'modifier-plannification', 'supprimer-plannification',
             'certification', 'bulletin', 'critere', 'create-epreuve','fichier',
            'filtre-par-personne-depense', 'filtre-par-personne-scolarite', 'reduction', 'ajouter-emargement', 'voir-emargement',
            'point-de-la-journee', 'point-de-la-journee-scolarite', 'point-de-la-journeee-depense', 'voir-presence','note','voir-list-presence-all'
            ,'emarger','liste-emargement','paiement','liste-paiement','filtre-par-personne-paiement','etat-caisse-tout-les-utilisateur'
        ];

        $secretaire_permissions = [
            'ajouter-plannification', 'modifier-plannification', 'supprimer-plannification',
            'ajouter-emploie-du-temps', 'modifier-emploie-du-temps', 'supprimer-emploie-du-temps',
            'ajouter-etudiant', 'modifier-etudiant', 'supprimer-etudiant',
            //'ajouter-depense', 'modifier-depense', 'supprimer-depense',
            'voir-emargement', 'voir-presence','voir-list-presence-all',
            'emarger','liste-emargement','emargement-du-mois','ajouter-emargement',
            'utilisateur','ajouter-utilisateur-etudiant','liste-utilisateur',
            'liste-utilisateur-etudiant','ajouter-utilisateur','filtre-par-personne-paiement'

        ];

        $comptable_permissions = [
            'ajouter-depense', 'modifier-depense', 'supprimer-depense',
             'point-de-la-journeee-depense',
            'ajouter-paiement', 'voir-emargement', 'gestion-scolarite',
            'point-de-la-journee-scolarite','emarger','liste-emargement','paiement','liste-paiement','etat-caisse-utilisateur'
        ];

        $tabpermissions = [
            'utilisateur','ajouter-utilisateur-personnel','ajouter-utilisateur-etudiant','liste-utilisateur',
            'liste-utilisateur-personnel', 'liste-utilisateur-etudiant',
            'voir-emploie-du-temps', 'ajouter-utilisateur', 'modifier-utilisateur', 'supprimer-utilisateur',
            'ajouter-critere', 'modifier-critere', 'supprimer-critere', 'ajouter-salle', 'modifier-salle',
            'supprimer-salle', 'ajouter-personnel', 'modifier-personnel', 'supprimer-personnel',
            'ajouter-bulletin', 'modifier-bulletin', 'supprimer-bulletin', 'customizer', 'certification',
            'bulletin', 'critere', 'create-epreuve', 'affecter-roles', 'ajouter-roles', 'etudiant', 'epreuve',
            'fichier', 'gestion-note-enseignant', 'ajouter-presence', 'voir-presence', 'voir-emargement',
            'voir-paiement', 'upload-fichier', 'admin', 'ajouter-formation', 'modifier-formation',
            'supprimer-formation', 'ajouter-module', 'modifier-module', 'supprimer-module', 'ajouter-depense',
            'modifier-depense', 'supprimer-depense', 'ajouter-emploie-du-temps', 'modifier-emploie-du-temps',
            'supprimer-emploie-du-temps', 'ajouter-cours', 'modifier-cours', 'supprimer-cours', 'ajouter-etudiant',
            'modifier-etudiant', 'supprimer-etudiant', 'ajouter-ue', 'modifier-ue', 'supprimer-ue', 'gestion-note',
            'ajouter-plannification', 'modifier-plannification', 'supprimer-plannification', 'filtre-par-personne-depense',
            'filtre-par-personne-scolarite', 'reduction', 'point-de-la-journee',
            'point-de-la-journee-scolarite', 'point-de-la-journeee-depense', 'voir-presence',
             'ajouter-paiement', 'gestion-scolarite','gestion-role','note','formule','upload-epreuve',
            'voir-list-presence-all','emarger','liste-emargement','mes-emargements','emargement-du-mois','ajouter-emargement','parametres',
            'paiement','liste-paiement','paiement-en-attente','filtre-par-personne-paiement','etat-caisse-utilisateur','etat-caisse-tout-les-utilisateur'
        ];

        // Créer les permissions
        foreach ($tabpermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

//        // Créer les permissions
//        $all_permissions = array_unique(array_merge(
//            $admin_permissions,
//            $personnel_permissions,
//            $etudiant_permissions,
//            $permissions_together
//        ));
//
//        foreach ($all_permissions as $permission) {
//            Permission::firstOrCreate(['name' => $permission]);
//        }

        // Attribution des permissions aux rôles
        $roles = [
            'SuperAdmin' => $superAdmin_permissions,
            'Admin' => array_merge($admin_permissions, $permissions_together),
            'Enseignant' => array_merge($personnel_permissions, $permissions_together),
            'Etudiant' => $etudiant_permissions,
            'Secretaire' => array_merge($secretaire_permissions, $permissions_together),
            'Comptable' => $comptable_permissions,
        ];

        foreach ($roles as $roleName => $permissions) {
            $role = Role::findByName($roleName);
            if ($role) {
                $role->syncPermissions($permissions);
            }
        }

//        // Les rôles "Personnel" et "Etudiant" obtiennent les permissions communes
//        $etudiant->givePermissionTo($permissions_together);
//        $personnel->givePermissionTo($permissions_together);
    }
}
