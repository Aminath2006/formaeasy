<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\FormationModuleCours;
use App\Models\Module;
use App\Models\Formation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Personnel;
use App\Models\Formation_Module_Cours;
use App\Models\FormationModuleCoursPersonnel;

class FormationModuleCoursPersonnelController extends Controller
{
    public function getModulesForPersonnel($formationId)
    {
        $formation = Formation::findOrFail($formationId);
        $modules = $formation->modules ;
        return response()->json(['modules' => $modules]);
    }

    public function getCoursByModulesforPersonnel(Request $request)
    {
        // Valider les entrées
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'personnelId' => 'required|exists:personnels,id',
        ]);

        // Récupérer les entités formation, module et personnel
        $formation = Formation::findOrFail($request->input('formationId'));
        $module = Module::findOrFail($request->input('moduleId'));
        $personnel = Personnel::findOrFail($request->input('personnelId'));

        // Récupérer les cours pour le module
        $cours_ids = FormationModuleCours::where('module_id', $module->id)->pluck('cours_id')->toArray();
        $cours = Cours::whereIn('id', $cours_ids)->get();

        // Récupérer les données de l'personnel pour la formation et le module
        $data = FormationModuleCoursPersonnel::query()
            ->where('formation_id', $formation->id)
            ->where('module_id', $module->id)
            ->where('personnel_id', $personnel->id)
            ->get();

        if ($cours->isEmpty()) {
            return response()->json(['success' => false]);
        } else {
            foreach ($cours as $cour) {
                $cour->existe = false;
                foreach ($data as $donne) {
                    if ($donne->cours_id == $cour->id) {
                        $cour->existe = true;
                        break;
                    }
                }
            }
            $html = view('dashboard.personnel.listcours', compact('cours'))->render();
            return response()->json(['html' => $html, 'success' => true, 'cours' => $cours]);
        }
    }

    public function addCoursByModulesforPersonnel(Request $request)
    {
        $validation = $this->validate($request, [
            'coursId' => 'required|exists:cours,id',
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'personnelId' => 'required|exists:personnels,id',
        ]);

        $coursId = $request->input('coursId');
        $moduleId = $request->input('moduleId');
        $formationId = $request->input('formationId');
        $personnelId = $request->input('personnelId');
        $message = 'Cours affecté à l\'personnel avec succès';

        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::query()
            ->where('cours_id', $coursId)
            ->where('module_id', $moduleId)
            ->where('formation_id', $formationId)
            ->where('personnel_id', $personnelId)
            ->first();

        if ($formationModuleCoursPersonnel) {
            FormationModuleCoursPersonnel::query()
                ->where('cours_id', $coursId)
                ->where('module_id', $moduleId)
                ->where('formation_id', $formationId)
                ->where('personnel_id', $personnelId)
                ->delete();

            $message = 'Cours supprimé avec succès';
            $action = 'delete';
        } else {
            FormationModuleCoursPersonnel::create([
                'cours_id' => $coursId,
                'module_id' => $moduleId,
                'formation_id' => $formationId,
                'personnel_id' => $personnelId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $action = 'add';
        }

        return response()->json(['message' => $message, 'success' => true, 'action' => $action]);
    }

    public function getCoursAddByModulesforPersonnel(Request $request)
    {
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'personnelId' => 'required|exists:personnels,id',
        ]);

        $formationId = $request->input('formationId');
        $moduleId = $request->input('moduleId');
        $personnelId = $request->input('personnelId');

        // Récupérer les cours associés au module et à la formation pour l'personnel
        $data = FormationModuleCoursPersonnel::query()
            ->where('formation_id', $formationId)
            ->where('module_id', $moduleId)
            ->where('personnel_id', $personnelId)
            ->with('formation', 'module', 'personnel') // Charger les relations formation, module et personnel
            ->get();

        $coursAjoutes = [];
        foreach ($data as $donne) {
            $coursAjoutes[] = Cours::find($donne->cours_id);
        }

        $html = view('dashboard.personnel.listeCoursAddByModuleforPersonnel', compact('coursAjoutes'))->render();
        return response()->json(['html' => $html, 'success' => true, 'coursAjoutes' => $coursAjoutes, 'data' => $data]);
    }
}
