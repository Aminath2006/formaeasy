<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Formation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Enseignant;
use App\Models\Formation_Module_Cours;
use App\Models\FormationModuleCoursEnseignant;

class FormationModuleCoursEnseignantController extends Controller
{
    public function getModulesForEnseignant($formationId)
    {
        $formation = Formation::findOrFail($formationId);
        $modules = $formation->modules;
        return response()->json(['modules' => $modules]);
    }

    public function getCoursByModulesforEnseignant(Request $request)
    {
        // Valider les entrées
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'enseignantId' => 'required|exists:enseignants,id',
        ]);

        // Récupérer les entités formation, module et enseignant
        $formation = Formation::findOrFail($request->input('formationId'));
        $module = Module::findOrFail($request->input('moduleId'));
        $enseignant = Enseignant::findOrFail($request->input('enseignantId'));

        // Récupérer les cours pour le module
        $cours_ids = Formation_Module_Cours::where('module_id', $module->id)->pluck('cours_id')->toArray();
        $cours = Cours::whereIn('id', $cours_ids)->get();

        // Récupérer les données de l'enseignant pour la formation et le module
        $data = FormationModuleCoursEnseignant::query()
            ->where('formation_id', $formation->id)
            ->where('module_id', $module->id)
            ->where('enseignant_id', $enseignant->id)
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
            $html = view('dashboard.enseignant.listcours', compact('cours'))->render();
            return response()->json(['html' => $html, 'success' => true, 'cours' => $cours]);
        }
    }

    public function addCoursByModulesforEnseignant(Request $request)
    {
        $validation = $this->validate($request, [
            'coursId' => 'required|exists:cours,id',
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'enseignantId' => 'required|exists:enseignants,id',
        ]);

        $coursId = $request->input('coursId');
        $moduleId = $request->input('moduleId');
        $formationId = $request->input('formationId');
        $enseignantId = $request->input('enseignantId');
        $message = 'Cours affecté à l\'enseignant avec succès';

        $formationModuleCoursEnseignant = FormationModuleCoursEnseignant::query()
            ->where('cours_id', $coursId)
            ->where('module_id', $moduleId)
            ->where('formation_id', $formationId)
            ->where('enseignant_id', $enseignantId)
            ->first();

        if ($formationModuleCoursEnseignant) {
            FormationModuleCoursEnseignant::query()
                ->where('cours_id', $coursId)
                ->where('module_id', $moduleId)
                ->where('formation_id', $formationId)
                ->where('enseignant_id', $enseignantId)
                ->delete();

            $message = 'Cours supprimé avec succès';
            $action = 'delete';
        } else {
            FormationModuleCoursEnseignant::create([
                'cours_id' => $coursId,
                'module_id' => $moduleId,
                'formation_id' => $formationId,
                'enseignant_id' => $enseignantId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $action = 'add';
        }

        return response()->json(['message' => $message, 'success' => true, 'action' => $action]);
    }

    public function getCoursAddByModulesforEnseignant(Request $request)
    {
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
            'enseignantId' => 'required|exists:enseignants,id',
        ]);

        $formationId = $request->input('formationId');
        $moduleId = $request->input('moduleId');
        $enseignantId = $request->input('enseignantId');

        // Récupérer les cours associés au module et à la formation pour l'enseignant
        $data = FormationModuleCoursEnseignant::query()
            ->where('formation_id', $formationId)
            ->where('module_id', $moduleId)
            ->where('enseignant_id', $enseignantId)
            ->with('formation', 'module', 'enseignant') // Charger les relations formation, module et enseignant
            ->get();

        $coursAjoutes = [];
        foreach ($data as $donne) {
            $coursAjoutes[] = Cours::find($donne->cours_id);
        }

        $html = view('dashboard.enseignant.listeCoursAddByModuleforEnseignant', compact('coursAjoutes'))->render();
        return response()->json(['html' => $html, 'success' => true, 'coursAjoutes' => $coursAjoutes, 'data' => $data]);
    }
}
