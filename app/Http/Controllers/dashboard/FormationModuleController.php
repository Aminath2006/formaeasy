<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\Module;
use Illuminate\Http\Request;

class FormationModuleController extends Controller
{
    public function dissocierModule(Request $request)
    {
        // Valider les données de la requête
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id'
        ]);

        // Récupérer les données de la requête
        $formationId = $request->input('formation_id');
        $moduleId = $request->input('module_id');

        // Récupérer l'instance de Formation
        $formation = Formation::findOrFail($formationId);

        // Dissocier le module de la formation
        $formation->modules()->detach($moduleId);

        // Retourner une réponse
        return response()->json(['message' => 'Module dissocié avec succès de la formation.']);
    }

    public function associerModule(Request $request)
    {
        // Valider les données de la requête
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id'
        ]);

        $formationId = $request->input('formation_id');
        $moduleId = $request->input('module_id');
        $formation = Formation::findOrFail($formationId);
        $module = Module::findOrFail($moduleId);
        $message='Module associé avec succès à la formation.';
        $attacher=false;
        if ($formation->modules()->where('module_id', $moduleId)->exists())
        {
            $formation_module = FormationModule::where([['module_id', $moduleId], ['formation_id', $formationId]])->with('souscriptions')->first();
            if ($formation_module && $formation_module->souscription)
            {
               $message='Ce Module ne peut pas être retiré';
            }
            else{
                $formation->modules()->detach($moduleId);
            $message='Module retiré avec succès.';
            }

        }else{
            $formation->modules()->attach($moduleId);
            $attacher=true;
        }

        return response()->json(['message' => $message,'attacher' => $attacher]);
        // Retourner une réponse
    }

    public function getModules(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);
        $modules = $formation->modules;
        return response()->json($modules);
    }
}
