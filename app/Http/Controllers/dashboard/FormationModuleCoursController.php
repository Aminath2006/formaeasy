<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\coefficient;
use App\Models\Cours;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class FormationModuleCoursController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:modifier-formation');
        $this->middleware('permission:modifier-module');
        $this->middleware('permission:modifier-cours');
    }

    public function getFormationByModule($moduleId)
    {
        $module = Module::findOrFail($moduleId);
        $formations = $module->formations()
            ->where('formations.cloture', false)
            ->where('formations.isdelete', false)
            ->get();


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

        $formation_module = FormationModule::query()
            ->where('module_id', $module->id)
            ->where('formation_id', $formation->id)
            ->pluck('id');

        // Récupération des IDs des cours associés au module et à la formation spécifiés
        $getcours_for_module_ids = FormationModuleCours::query()
            ->where('formation_module_id', $formation_module)
            ->pluck('cours_id')
            ->toArray();

        // Récupération de tous les cours disponibles
        $all_cours = Cours::where('isdelete', false)->get();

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
        $request->validate([
            'coursId' => 'required|exists:cours,id',
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
        ]);

        $coursId = $request->input('coursId');
        $moduleId = $request->input('moduleId');
        $formationId = $request->input('formationId');

        $formationModule = FormationModule::where('module_id', $moduleId)
            ->where('formation_id', $formationId)
            ->firstOrFail();

        $formationModuleCours = FormationModuleCours::where('formation_module_id', $formationModule->id)
            ->where('cours_id', $coursId)
            ->first();

        if ($formationModuleCours) {
            $formationModuleCours->delete();
            $coefficient = Coefficient::where('formation_module_cours_id', $formationModuleCours->id);
            $coefficient->delete();
            $message = 'Cours supprimé avec succès';
        } else {
            $formationModuleCours = FormationModuleCours::create([
                'formation_module_id' => $formationModule->id,
                'cours_id' => $coursId,
            ]);
            Coefficient::create([
                'formation_module_cours_id' => $formationModuleCours->id,
            ]);
            $message = 'Cours ajouté avec succès';
        }

        return response()->json(['message' => $message, 'success' => true]);
    }


    public function getCoursAddByModules(Request $request)
    {
        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
        ]);

        $formation = $request->input('formationId');
        $module = $request->input('moduleId');

        $formation_module = FormationModule::query()
            ->where('module_id', $module)
            ->where('formation_id', $formation)
            ->pluck('id');

        // Récupérer les cours associés au module et à la formation
        $data = FormationModuleCours::query()
            ->where('formation_module_id', $formation_module)
            ->get();
        $coefficients = [];
        $coursAjoutes = [];
        $allCoefficients = [];
        foreach ($data as $donne) {
            $cours = Cours::find($donne->cours_id);
            $coefficients = Coefficient::where('formation_module_cours_id', $donne->id)->first();
            // Ajouter le coefficient à la liste des coefficients si ce n'est pas null
            if ($coefficients) {
                $allCoefficients[] = $coefficients;
            }
            $coursAjoutes[] = [
                'cours' => $cours,
                'coefficient' => $coefficients,
            ];


        }

        $coef = [];
        foreach ($allCoefficients as $coefficient) {
            $coef[] = [
                'id' => $coefficient->id,
                'coefficient' => $coefficient->coefficient,
                'moyenne' => $coefficient->moyenne,
            ];
        }

        $html = view('dashboard.module.listeCoursAddByModule', compact('coursAjoutes', 'coef'))->render();
        return response()->json(['html' => $html, 'success' => true, 'coursAjoutes' => $coursAjoutes, 'data' => $data, 'donnee' => $coef]);
    }

    public function updateCoefficient(Request $request)
    {
        $request->validate([
            'coefficient' => 'required|numeric|min:1',
            'moyenne' => 'required|numeric|min:8',
            'coefficient_id' => 'required|exists:coefficients,id',
        ]);
        $coefficient = Coefficient::findOrFail($request->input('coefficient_id'));
        $coefficient->coefficient = $request->input('coefficient');
        $coefficient->moyenne = $request->input('moyenne');
        $coefficient->save();

        return response()->json(['success' => true]);
    }

    public function genererPdfCoursByModule(Request $request)
    {
        $validation = $this->validate($request, [
            'moduleIdInput' => 'required|exists:modules,id',
            'formationIdInput' => 'required|exists:formations,id',
        ]);

        $formation = $request->input('formationIdInput');
        $module = $request->input('moduleIdInput');

        $formation_module = FormationModule::query()
            ->where('module_id', $module)
            ->where('formation_id', $formation)
            ->pluck('id');

        // Récupérer les cours associés au module et à la formation
        $data = FormationModuleCours::query()
            ->where('formation_module_id', $formation_module)
            ->get();
        $coefficients = [];
        $coursAjoutes = [];
        $allCoefficients = [];
        foreach ($data as $donne) {
            $cours = Cours::find($donne->cours_id);
            $coefficients = Coefficient::where('formation_module_cours_id', $donne->id)->first();
            // Ajouter le coefficient à la liste des coefficients si ce n'est pas null
            if ($coefficients) {
                $allCoefficients[] = $coefficients;
            }
            $coursAjoutes[] = [
                'cours' => $cours,
                'coefficient' => $coefficients,
            ];


        }

        $coef = [];
        foreach ($allCoefficients as $coefficient) {
            $coef[] = [
                'id' => $coefficient->id,
                'coefficient' => $coefficient->coefficient,
                'moyenne' => $coefficient->moyenne,
            ];
        }

        $formation = Formation::find($formation);


        $pdf = PDF::loadView('pdf.coursFomationModule', [
            'coursAjoutes' => $coursAjoutes,
            'coef' => $coef,
            'formation' => $formation,
        ])->setPaper('A4', 'landscape');

        return $pdf->download('notes_etudiants.pdf');

    }
}
