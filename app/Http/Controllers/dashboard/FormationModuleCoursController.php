<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Module;
use App\Models\Cours;
use Illuminate\Http\Request;

class FormationModuleCoursController extends Controller
{
    public function dissocierCours(Request $request)
    {
        // Valider les données de la requête
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id',
            'cours_id' => 'required|exists:cours,id'
        ]);

        // Récupérer les données de la requête
        $formationId = $request->input('formation_id');
        $moduleId = $request->input('module_id');
        $coursId = $request->input('cours_id');

        // Dissocier le cours du module pour une formation spécifique
        $formation = Formation::findOrFail($formationId);
        $formation->modules()->find($moduleId)->cours()->detach($coursId);

        // Retourner une réponse
        return response()->json(['message' => 'Cours dissocié avec succès du module pour la formation.']);
    }

    public function associerCours(Request $request)
    {
        // Valider les données de la requête
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id',
            'cours_id' => 'required|exists:cours,id'
        ]);

        $formationId = $request->input('formation_id');
        $moduleId = $request->input('module_id');
        $coursId = $request->input('cours_id');

        $formation = Formation::findOrFail($formationId);
        $module = $formation->modules()->find($moduleId);
        $cours = Cours::findOrFail($coursId);

        $message = 'Cours associé avec succès au module pour la formation.';
        $attacher = false;

        if ($module->cours()->where('cours_id', $coursId)->exists()) {
            $module->cours()->detach($coursId);
            $message = 'Cours retiré avec succès.';
        } else {
            $module->cours()->attach($coursId);
            $attacher = true;
        }

        return response()->json(['message' => $message, 'attacher' => $attacher]);
    }

    public function getCours(Request $request, $formation_id, $module_id)
    {
        $formations = Formation::findOrFail($formation_id);
        $modules = $formations->modules()->findOrFail($module_id);
        $cours = $modules->cours;
        return response()->json($cours);
    }
}
