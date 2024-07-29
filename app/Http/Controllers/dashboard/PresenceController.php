<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Presence;
use App\Models\Formation;
use App\Models\Personnel;
use App\Models\Souscription;
use Illuminate\Http\Request;
use App\Models\PersonnelInfo;
use App\Models\FormationModule;
use App\Http\Controllers\Controller;
use App\Models\FormationModuleCours;
use Illuminate\Support\Facades\Auth;
use App\Models\FormationModuleCoursPersonnel;

class PresenceController extends Controller
{
    public function index()
    {
        $user_personnel_id = Auth::user()->personnel_id;
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('personnels_id', $user_personnel_id)
            ->with(['formation_module_cours.formation_module.formation', 'formation_module_cours.formation_module.module', 'formation_module_cours.cours'])
            ->get();

        $formation_module_cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $formation = $fmc->formation_module;
            $formationName = $formation->formation->nom;
            $moduleName = $formation->module->nom;
            $coursName = $fmc->cours->nom;

            // Grouper par module au sein de la formation
            $formation_module_cours[] = [
                'id' => $fmc->id,
                'fm_id' => $fmc->formation_module->id,
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
            ];
        }
        return view('dashboard.presence.index', compact('formation_module_cours'));
    }

    public function getListEtudiantFromModule(Request $request)
    {
        $request->validate([
            'formation_module_id' => 'required|exists:formation_module,id',
        ]);

        $etudiants = Souscription::query()
            ->where('formation_module_id', $request->input('formation_module_id'))
            ->pluck('etudiants_id')
            ->toArray();

        $etudiants = Etudiant::whereIn('id', $etudiants)->get();

        $html = view('dashboard.presence.listetudiants', compact('etudiants'))->render();
        return response()->json(['html' => $html, 'success' => true]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'formation_module_cours_id' => 'required|exists:formation_module_cours,id',
            'etudiants' => 'required|array',
            'etudiants.*.etudiant_id' => 'required|exists:etudiants,id',
            'etudiants.*.statut' => 'required|boolean',
        ]);

        try {
            foreach ($request->etudiants as $etudiant) {
                Presence::create([
                    'personnels_id' => Auth::user()->personnel_id,
                    'etudiants_id' => $etudiant['etudiant_id'],
                    'formation_module_cours_id' => $request['formation_module_cours_id'], // Assurez-vous que c'est une seule valeur
                    'statut' => $etudiant['statut'],
                ]);
            }
            $message = 'Presence marquée avec succès';
            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }



    public function show($id)
    {
        //
    }

    public function formationGet(Request $request)
    {
        $data = $request->validate([
            'formation_id' => 'required|exists:formations,id',
        ]);
        $formation = Formation::find($data['formation_id']);
        $modules = $formation->modules; // get all module
        if ($modules->count() > 0) {
            return response()->json(['success' => true, 'modules' => $modules]);
        }
    }


    public function moduleGet(Request $request)
    {
        $data = $request->validate([
            'module_id' => 'required|exists:modules,id',
        ]);
        $module = Module::find($data['module_id']);
        $cours = $module->cours; // get all cours
        if ($cours->count() > 0) {
            return response()->json(['success' => true, 'cours' => $cours]);
        }
    }

    public function voir_list_presence()
    {
        $formations = Formation::all();
        $personnels = Personnel::all();
        return view('dashboard.presence.listpresence', compact('formations', 'personnels'));
    }

    public function filterPresences(Request $request)
    {

        $query = Presence::query();

        if ($request->filled('formation')) {
            $query->where('formation_id', $request->formation);
        }
        if ($request->filled('module')) {
            $query->where('module_id', $request->module);
        }
        if ($request->filled('cours')) {
            $query->where('cours_id', $request->cours);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('personnel')) {
            $query->where('personnel_id', $request->personnel);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $presences = $query->get();

        $html = view('dashboard.presence.tableBody', compact('presences'))->render();
        return response()->json(['html' => $html, 'success' => true]);
    }
}
