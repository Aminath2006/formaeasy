<?php

namespace App\Http\Controllers\dashboard;

use App\Models\User;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Presence;
use App\Models\Personnel;
use App\Models\Souscription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FormationModuleCoursPersonnel;

class PresenceController extends Controller
{
    public function index()
    {
        $modules = Module::all();
        return view('dashboard.presence.index', compact('modules'));
    }

    public function coursByModulebyUser(Request $request)
    {

        $data = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'user_id' => 'required|exists:users,id',
        ]);
        $user = User::where('id', $data['user_id'])->first();
        $personnel = Personnel::where('id', $user->personnel_id)->first();
        $coursmodule = FormationModuleCoursPersonnel::where('module_id', $data['module_id'])
            ->where('personnel_id', $personnel->id)
            ->pluck('cours_id')->toArray();
        $cours = Cours::whereIn('id', $coursmodule)->get();
        if ($cours->count() > 0) {
            return response()->json(['success' => true, 'cours' => $cours]);
        }
    }

    public function getListEtudiantFromModule(Request $request)
    {
        $data = $request->validate([
            'module_id' => 'required|exists:modules,id',
        ]);
        $etudiants = Souscription::query()
            ->where('modules_id', $data['module_id'])
            ->pluck('etudiants_id')->toArray();
        $etudiants = Etudiant::whereIn('id', $etudiants)->get();
        $html = view('dashboard.presence.listetudiants', compact('etudiants'))->render();
        return response()->json(['html' => $html, 'success' => true]);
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
}
