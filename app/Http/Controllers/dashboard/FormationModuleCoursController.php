<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Formation_Module_Cours;
use Illuminate\Support\Facades\Response;

class FormationModuleCoursController extends Controller
{
    public function getFormationByModule($moduleId)
    {
        $module = Module::findOrFail($moduleId);
        $formations = $module->formations;


        if ($formations) {
            return response()->json(['success' => true, 'formations' => $formations]);
        } else {
            return response()->json(['success' => false, 'message' => 'Aucune formation trouvée pour ce module.']);
        }
    }


    public function getCoursByModule(Request $request)
    {
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
        ]);

        $formation = Formation::findOrFail($request->input('formationId'));
        $module = Module::findOrFail($request->input('moduleId'));

        // Récupérer les cours pour le module
        $getcours = Formation_Module_Cours::where('module_id', $module->id)->get();
        $cours = Cours::whereNotIn('id', $getcours->pluck('cours_id'))->get();

        // Si aucun cours n'est associé au module, récupérer tous les cours
        if ($cours->isEmpty()) {
            $cours = Cours::all();
        }

        // Récupérer les données de la table pivot pour ce module et cette formation
        $data = DB::table('formation_module_cours') // Utilisez le nom correct de la table
            ->where('formation_id', $formation->id)
            ->where('module_id', $module->id)
            ->get();

        foreach ($cours as $cour) {
            $cour->existe = false;

            foreach ($data as $donne) {
                if ($donne->cours_id == $cour->id) {
                    $cour->existe = true;
                    break;
                }
            }
        }

        $html = view('dashboard.module.listcours', compact('cours'))->render();
        return response()->json(['html' => $html, 'success' => true, 'cours' => $cours]);
    }

    public function addCoursByModules(Request $request)
    {
        $validation = $this->validate($request, [
            'coursId' => 'required|exists:cours,id',
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
        ]);

        $coursId = $request->input('coursId');
        $moduleId = $request->input('moduleId');
        $formationId = $request->input('formationId');
        $message = 'Cours ajouté avec succès';

        $formation_module_cours = DB::table('formation_module_cours')
            ->where('cours_id', $coursId)
            ->where('module_id', $moduleId)
            ->where('formation_id', $formationId)
            ->first();

        if ($formation_module_cours) {
            DB::table('formation_module_cours')
                ->where('cours_id', $coursId)
                ->where('module_id', $moduleId)
                ->where('formation_id', $formationId)
                ->delete();

            $message = 'Cours supprimé avec succès';
        } else {
            DB::table('formation_module_cours')->insert([
                'cours_id' => $coursId,
                'module_id' => $moduleId,
                'formation_id' => $formationId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return response()->json(['message' => $message, 'success' => true]);
    }

    public function getCoursAddByModules(Request $request)
    {
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
        ]);

        $formationId = $request->input('formationId');
        $moduleId = $request->input('moduleId');


        // Récupérer les cours associés au module et à la formation
        $data = Formation_Module_Cours::query()
        ->where('formation_id', $formationId)
        ->where('module_id', $moduleId)
        ->with('formation', 'module') // Charger les relations formation et module
        ->get();

        $coursAjoutes = [];
        foreach ($data as $donne) {
            $coursAjoutes[] = Cours::find($donne->cours_id);
        }

        $html = view('dashboard.module.listeCoursAddByModule', compact('coursAjoutes'))->render();
        return response()->json(['html' => $html, 'success' => true, 'coursAjoutes' => $coursAjoutes, 'data' => $data]);
    }
}
