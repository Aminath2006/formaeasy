<?php

namespace App\Http\Controllers\dashboard;

use App\Models\User;
use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\Presence;
use App\Models\Formation;
use App\Models\Personnel;
use App\Models\Souscription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FormationModule;
use Illuminate\Support\Facades\Auth;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\PersonnelInfo;

class PresenceController extends Controller
{
    public function index()
    {
        $user = Auth::user()->personnel_id;

        $modules = PersonnelInfo::where('personnel_id', $user)->get()->unique('module_id');
        return view('dashboard.presence.index', compact('modules'));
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

    public function coursByModulebyUser(Request $request)
    {

        $request->validate([
            'module_id' => 'required|exists:modules,id',
        ]);

        $coursmodule = PersonnelInfo::where('module_id', $request->input('module_id'))
            ->where('personnel_id', Auth::user()->personnel_id)->pluck('cours_id')->toArray();

        $cours = Cours::whereIn('id', $coursmodule)->get();

        if ($cours->count() > 0) {
            return response()->json(['success' => true, 'cours' => $cours]);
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

        return

        // $html = view('dashboard.presence.listetudiants', compact('etudiants'))->render();
        // return response()->json(['html' => $html, 'success' => true]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'personnel_id' => 'required|exists:personnels,id',
            'module_id' => 'required|exists:modules,id',
            'cours_id' => 'required|exists:cours,id',
            'etudiants' => 'required|array',
            'etudiants.*.etudiant_id' => 'required|exists:etudiants,id',
            'etudiants.*.statut' => 'required|boolean',
        ]);

        try {
            foreach ($request->etudiants as $etudiant) {
                Presence::create([
                    'personnel_id' => $request->personnel_id,
                    'etudiant_id' => $etudiant['etudiant_id'],
                    'module_id' => $request->module_id,
                    'cours_id' => $request->cours_id,
                    'statut' => $etudiant['statut'],
                ]);
            }

            return response()->json(['success' => true]);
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
