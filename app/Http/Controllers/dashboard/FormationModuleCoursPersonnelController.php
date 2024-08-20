<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\EmploiDuTemps;
use App\Models\Formation;
use App\Models\Formation_Module_Cours;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\FormationModuleCoursPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormationModuleCoursPersonnelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:modifier-formation');
        $this->middleware('permission:modifier-module');
        $this->middleware('permission:modifier-cours');
        $this->middleware('permission:modifier-personnel');
    }

    // c'est bon
    public function getModulesForPersonnel($formationId)
    {
        $formation = Formation::findOrFail($formationId);
        $modules = $formation->modules;
        return response()->json(['modules' => $modules]);
    }
    public function getCoursByModulesforPersonnel(Request $request)
    {
        // Valider les entrées
        $validation = $request->validate([
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'personnelId' => 'required|exists:personnels,id',
        ]);

        // Récupérer l'entité FormationModule
        $formationModule = FormationModule::where('module_id', $validation['moduleId'])
            ->where('formation_id', $validation['formationId'])
            ->first();

        // Vérifier si formationModule existe
        if (!$formationModule) {
            return response()->json(['success' => false, 'message' => 'Formation Module not found']);
        }

        // Récupérer les FormationModuleCours associés
        $formationModuleCours = FormationModuleCours::where('formation_module_id', $formationModule->id)
            ->with('cours')
            ->get();

        // Vérifier s'il y a des cours associés
        if ($formationModuleCours->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Aucun cours n\'est associé à ce module']);
        }

        // Récupérer les IDs des FormationModuleCours
        $formationModuleCoursIds = $formationModuleCours->pluck('id')->toArray();

        // Récupérer les relations FormationModuleCoursPersonnel pour le personnel donné
        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::whereIn('form_mod_cours_id', $formationModuleCoursIds)
            ->where('personnels_id', $validation['personnelId'])
            ->get();

        // Récupérer les cours associés
        $cours = Cours::whereIn('id', $formationModuleCours->pluck('cours_id'))->get();

        // Créer une collection des cours avec l'information si assigné ou non
        $cours = $formationModuleCours->map(function ($formationModuleCour) use ($formationModuleCoursPersonnel) {
            $cours = $formationModuleCour->cours;
            $cours->existe = $formationModuleCoursPersonnel->contains('form_mod_cours_id', $formationModuleCour->id);
            return $cours;
        });
        // Générer le HTML de la vue
        $html = view('dashboard.personnel.listcours', compact('cours'))->render();

        return response()->json(['html' => $html, 'success' => true, 'cours' => $cours]);
    }

    public function addCoursByModulesforPersonnel(Request $request)
    {
        $validation = $request->validate([
            'coursId' => 'required|exists:cours,id',
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'personnelId' => 'required|exists:personnels,id',
        ]);

        // Récupérer les entités formation, module et cours
        $formationModule = FormationModule::where('module_id', $validation['moduleId'])
            ->where('formation_id', $validation['formationId'])
            ->first();

        if (!$formationModule) {
            return response()->json(['message' => 'Formation ou module introuvable', 'success' => false]);
        }

        $formationModuleCours = FormationModuleCours::where('formation_module_id', $formationModule->id)
            ->where('cours_id', $validation['coursId'])
            ->first();

        if (!$formationModuleCours) {
            return response()->json(['message' => 'Cours introuvable pour cette formation et module', 'success' => false]);
        }

        // Vérifier si le cours est déjà associé à un autre personnel
        $existingAssociation = FormationModuleCoursPersonnel::with('personnel')
            ->where('form_mod_cours_id', $formationModuleCours->id)
            ->where('personnels_id', '!=', $validation['personnelId']) // Vérifier pour un autre personnel
            ->first();

        if ($existingAssociation) {
            $nompersonnel = $existingAssociation->personnel->nom . ' ' .$existingAssociation->personnel->prenom;
            return response()->json(['message' => 'Ce cours est déjà associé au personnel ' . $nompersonnel, 'success' => false]);
        }

        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::where('form_mod_cours_id', $formationModuleCours->id)
            ->where('personnels_id', $validation['personnelId'])
            ->first();

        DB::beginTransaction();
        try {
            if ($formationModuleCoursPersonnel) {

                $formationModule = FormationModule::where('module_id', $validation['moduleId'])
                    ->where('formation_id', $validation['formationId'])
                    ->first();
                $emploie_du_temps = EmploiDuTemps::where('formation_module_id', $formationModule->id)->with('details')->get();
                if ($emploie_du_temps->isEmpty()) {
                    // Si aucun emploi du temps, suppression de l'association
                    $formationModuleCoursPersonnel->delete();
                    $message = 'Cours supprimé avec succès';
                    $action = 'delete';
                } else {
                    // Si l'emploi du temps existe, vérification des détails
                    foreach ($emploie_du_temps as $emploie_du_temp) {
                        foreach ($emploie_du_temp->details as $detail) {
                            if ($detail->cours_id == $validation['coursId']) {
                                // Si le cours est lié à l'emploi du temps, retour d'un message d'erreur
                                return response()->json(['message' => 'Ce Cours est déja Lié a un emploie du temps.', 'success' => false]);
                            }
                        }
                    }
                    // Si aucun lien trouvé, vous pouvez supprimer
                    $formationModuleCoursPersonnel->delete();
                    $message = 'Cours supprimé avec succès';
                    $action = 'delete';
                }

            } else {
                FormationModuleCoursPersonnel::create([
                    'form_mod_cours_id' => $formationModuleCours->id,
                    'personnels_id' => $validation['personnelId']
                ]);
                $message = 'Cours affecté au personnel avec succès';
                $action = 'add';
            }
            DB::commit();

            return response()->json(['message' => $message, 'success' => true, 'action' => $action]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Une erreur s\'est produite. Veuillez réessayer.', 'success' => false]);
        }
    }


    public function getCoursAddByModulesforPersonnel(Request $request)
    {
        // Valider les entrées
        $validation = $request->validate([
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'personnelId' => 'required|exists:personnels,id',
        ]);

        // Récupérer l'entité FormationModule
        $formationModule = FormationModule::where('module_id', $validation['moduleId'])
            ->where('formation_id', $validation['formationId'])
            ->first();

        // Vérifier si formationModule existe
        if (!$formationModule) {
            return response()->json(['success' => false, 'message' => 'Formation et Module not found']);
        }

        // Récupérer les FormationModuleCours associés au module et à la formation
        $formationModuleCours = FormationModuleCours::where('formation_module_id', $formationModule->id)
            ->with('cours')
            ->get();

        // Vérifier s'il y a des cours associés
        if ($formationModuleCours->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Aucun cours n\'est associé à ce module']);
        }

        // Récupérer les IDs des FormationModuleCours
        $formationModuleCoursIds = $formationModuleCours->pluck('id')->toArray();

        // Récupérer les relations FormationModuleCoursPersonnel pour le personnel donné
        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::whereIn('form_mod_cours_id', $formationModuleCoursIds)
            ->where('personnels_id', $validation['personnelId'])
            ->get();

        // Construire la liste des cours ajoutés
        $coursAjoutes = [];

        // Parcourir les FormationModuleCours pour vérifier l'association avec FormationModuleCoursPersonnel
        foreach ($formationModuleCours as $fmc) {
            // Vérifier si ce FormationModuleCours est associé au personnel donné
            $isAdded = $formationModuleCoursPersonnel->contains('form_mod_cours_id', $fmc->id);

            // Si ajouté, récupérer les détails du cours et l'ajouter à la liste
            if ($isAdded) {
                $coursAjoutes[] = $fmc->cours;
            }
        }

        // Générer le HTML de la vue
        $html = view('dashboard.personnel.listeCoursAddByModuleforPersonnel', compact('coursAjoutes'))->render();

        return response()->json([
            'html' => $html,
            'success' => true,
            'coursAjoutes' => $coursAjoutes,
        ]);
    }
}
