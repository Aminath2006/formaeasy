<?php

namespace App\Http\Controllers\dashboard;

use App\Models\User;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Personnel;
use App\Models\Note_Formule;
use App\Models\NoteEtudiant;
use App\Models\Souscription;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;
use App\Http\Controllers\Controller;
use App\Models\FormationModuleCoursPersonnel;

class NoteEtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::all();
        $note_types = Note_Formule::whereNull('formule')->get();

        return view('dashboard.noteetudiant.index', compact('modules', 'note_types'));
    }

    // $enteteTableau = view('dashboard.noteetudiant.entete_tableau', compact('noteFormules'))->render();

    /**
     * Show the form for creating a new resource.
     */
    public function list()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function getCoursByModuleForNotes(Request $request)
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
    public function generateFullTable(Request $request)
    {
        $data = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'cours_id' => 'required|exists:cours,id',
            'note_type_id' => 'required|exists:note__formules,id',
        ]);

        $moduleId = $data['module_id'];
        $coursId = $data['cours_id'];
        $noteTypeId = $data['note_type_id'];

        // Récupérer le module
        $module = Module::find($moduleId);

        $etudiantdata = Souscription::query()
            ->where('modules_id', $module->id)
            ->pluck('etudiants_id')->toArray();
        $etudiants = Etudiant::whereIn('id', $etudiantdata)->get();

        // Récupérer les types de notes
        $noteTypes = Note_Formule::where('id', $noteTypeId)->get();

        $noteTypeNom = Note_Formule::where('id', $noteTypeId)->pluck('name')->first();

        // Récupérer les notes des étudiants pour le module, le cours et le type de note spécifiés
        $notes = NoteEtudiant::where('modules_id', $module->id)
            ->where('cours_id', $coursId)
            ->where('note__formules_id', $noteTypeId)
            ->get()
            ->groupBy('etudiants_id');

        // Passer les étudiants, les notes et les types de notes à la vue
        $html = view('dashboard.noteetudiant.fulltableau', compact('etudiants', 'notes', 'noteTypes', 'noteTypeNom'))->render();

        return response()->json(['html' => $html]);
    }

    public function updateAll(Request $request)
    {
        $notes = $request->input('notes');

        foreach ($notes as $etudiantId => $noteValue) {
            $note = NoteEtudiant::where('etudiants_id', $etudiantId)
                ->where('modules_id', $request->module_id)
                ->where('cours_id', $request->cours_id)
                ->where('note__formules_id', $request->note_type_id)
                ->first();

            if ($note) {
                $note->note = $noteValue;
                $note->save();
            } else {
                NoteEtudiant::create([
                    'etudiants_id' => $etudiantId,
                    'modules_id' => $request->module_id,
                    'cours_id' => $request->cours_id,
                    'note__formules_id' => $request->note_type_id,
                    'note' => $noteValue,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }
}
