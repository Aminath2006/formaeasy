<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\FormationModuleCours;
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

        // Récupération des IDs des cours associés au module et à la formation spécifiés
        $getcours_for_module_ids = FormationModuleCours::query()
            ->where('module_id', $module->id)
            ->where('formation_id', $formation->id)
            ->pluck('cours_id')
            ->toArray();

        // Récupération de tous les cours disponibles
        $all_cours = Cours::all();

        // Parcours de tous les cours disponibles pour ajouter la propriété 'existe'
        foreach ($all_cours as $cour) {
            // Vérification si le cours est dans la liste des cours associés
            $cour->existe = in_array($cour->id, $getcours_for_module_ids);
        }

         // Rendu du contenu HTML de la vue listcours avec tous les cours modifiés
        $html = view('dashboard.module.listcours', compact('all_cours'))->render();

        // Retourne une réponse JSON avec le contenu HTML rendu et un indicateur de succès
        return response()->json(['html' => $html, 'success' => true]);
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
        $data = FormationModuleCours::query()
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
