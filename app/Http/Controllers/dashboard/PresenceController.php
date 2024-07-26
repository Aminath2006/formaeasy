<?php

namespace App\Http\Controllers\dashboard;

use App\Models\User;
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
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\FormationModuleCours;
use Illuminate\Support\Facades\Auth;
use App\Models\FormationModuleCoursPersonnel;

class PresenceController extends Controller
{
    public function index()
    {
        $user = Auth::user()->personnel_id;

        // Récupérer les modules associés au personnel
        $modules = PersonnelInfo::where('personnel_id', $user)->get();

        // Filtrer les doublons
        $uniqueModules = $modules->unique(function ($item) {
            return $item->module_id . '-' . $item->formation_id;
        });

        // Grouper par formation
        $groupedModules = $uniqueModules->groupBy('formation_nom')->map(function ($modules) {
            return $modules->groupBy('module_nom');
        });

        return view('dashboard.presence.index', compact('groupedModules'));
    }



    public function show($id)
    {
        //
    }

    public function getModuleByFormation(Request $request)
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

    public function coursByModuleByUser(Request $request)
    {
        // Validation de la requête
        $request->validate([
            'module_id' => 'required|exists:modules,id',
        ]);

        // Récupérer l'utilisateur connecté
        $personnelId = Auth::user()->personnel_id;

        // Trouver les formations-modules associés au module_id
        $formationModuleIds = FormationModule::where('module_id', $request->input('module_id'))->pluck('id');

        // Trouver les formations-modules-cours associés aux formationModules
        $formationModuleCoursIds = FormationModuleCours::whereIn('formation_module_id', $formationModuleIds)->pluck('id');

        // Trouver les formation_module_cours associés au personnel
        $personnelFormationModuleCours = FormationModuleCoursPersonnel::where('personnels_id', $personnelId)
            ->whereIn('form_mod_cours_id', $formationModuleCoursIds)
            ->pluck('form_mod_cours_id');

        // Récupérer les cours associés via les IDs obtenus
        $cours = Cours::whereIn('id', function ($query) use ($personnelFormationModuleCours) {
            $query->select('cours_id')
                ->from('formation_module_cours')
                ->whereIn('id', $personnelFormationModuleCours);
        })->get();

        // Retourner la réponse JSON
        if ($cours->count() > 0) {
            return response()->json(['success' => true, 'cours' => $cours]);
        } else {
            return response()->json(['success' => false, 'message' => 'Aucun cours trouvé pour ce module et ce personnel.']);
        }
    }



    public function getListEtudiantFromModule(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
        ]);
        $moduleInfo = FormationModule::where('module_id', $request->input('module_id'))->pluck('id')->first();

        $etudiants = Souscription::query()
            ->where('formation_module_id', $moduleInfo)
            ->pluck('etudiants_id')->toArray();

        $etudiants = Etudiant::whereIn('id', $etudiants)->get();

        $html = view('dashboard.presence.listetudiants', compact('etudiants'))->render();
        return response()->json(['html' => $html, 'success' => true]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id',
            'cours_id' => 'required|exists:cours,id',
            'etudiants' => 'required|array',
            'etudiants.*.etudiant_id' => 'required|exists:etudiants,id',
            'etudiants.*.statut' => 'required|boolean',
        ]);

        $formation_module = FormationModule::where('module_id', $request->input('module_id'))
            ->where('formation_id', $request->input('formation_id'))->pluck('id')->first();

        $formation_module_cours_id = FormationModuleCours::where('formation_module_id', $formation_module)
            ->where('cours_id', $request->input('cours_id'))
            ->pluck('id')->first(); // Utilisez first() pour obtenir une seule valeur

        try {
            foreach ($request->etudiants as $etudiant) {
                Presence::create([
                    'personnels_id' => Auth::user()->personnel_id,
                    'etudiants_id' => $etudiant['etudiant_id'],
                    'formation_module_cours_id' => $formation_module_cours_id, // Assurez-vous que c'est une seule valeur
                    'statut' => $etudiant['statut'],
                ]);
            }
            $message = 'Presence marquée avec succès';
            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    public function voir_list_presence()
    {
        $formations = Formation::all();
        return view('dashboard.presence.listpresence', compact('formations'));
    }

    public function filterPresences(Request $request)
    {
        $query = Presence::query();

        if ($request->input('module_id') !== null) {
            $query->where('module_id', $request->input('module_id'));
        }

        if ($request->input('cours_id') !== null) {
            $query->where('cours_id', $request->input('cours_id'));
        }

        if ($request->input('statut') !== null) {
            $query->where('statut', $request->input('statut'));
        }

        $presences = $query->with(['etudiant', 'module', 'cours'])->paginate(10);

        $html = view('dashboard.presence.tableBody', compact('presences'))->render();
        return response()->json(['html' => $html, 'success' => true]);
    }
}
