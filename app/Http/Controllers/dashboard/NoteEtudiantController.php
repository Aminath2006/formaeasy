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
use Illuminate\Support\Facades\Auth;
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
        $modules = FormationModuleCoursPersonnel::query()->with(['module','formation','cours'])->where('personnel_id',Auth::user()->personnel_id)->get()  ;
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
        $module = Module::find($moduleId);
        $etudiantdata = Souscription::query()
            ->where('modules_id', $module->id)
            ->pluck('etudiants_id')->toArray();
        $etudiants = Etudiant::whereIn('id', $etudiantdata)->get();
        $noteTypes = Note_Formule::where('id', $noteTypeId)->get();
        $noteTypeNom = Note_Formule::where('id', $noteTypeId)->pluck('name')->first();
        $noteEtudiants = [];
        foreach ($etudiants as $etudiant)
        {
            $noteEtudiant = NoteEtudiant::query()->where('etudiants_id', $etudiant)
                ->where('modules_id', $module->id)
                ->where('note__formules_id', $noteTypeId)
                ->where('cours_id', $coursId)
                ->get()
            ;
            $noteEtudiants[] = [
                'id' => $etudiant->id,
                'nom' => $etudiant->nom,
                'note' => sizeof($noteEtudiant)> 0 ? $noteEtudiant->note : '-',


            ];

         }


        $html = view('dashboard.noteetudiant.fulltableau', compact('etudiants', 'noteEtudiants', 'noteTypes', 'noteTypeNom'))->render();

        return response()->json(['html' => $html,'etudiants'=>$etudiants,'notes' => $noteEtudiants, 'noteTypes' => $noteTypes]);
    }

    public function saveNotes(Request $request)
    {
        $noteEtudiantsData = json_decode($request->input('noteEtudiants'), true);
        $souscription = $request->input('souscription');

        $objetSouscription = FormationModuleCoursPersonnel::find($souscription);

        foreach ($noteEtudiantsData as $noteEtudiantData) {
            if ($noteEtudiantData['note'] !=='' || $noteEtudiantData['note'] !== null || $noteEtudiantData['note'] !== '-')
            {
                // Vérifier si une note étudiante existe déjà
                $existingNote = NoteEtudiant::query()
                    ->where('modules_id', $noteEtudiantData['modules_id'])
                    ->where('cours_id', $noteEtudiantData['cours_id'])
                    ->where('etudiants_id', $noteEtudiantData['etudiants_id'])
                    ->where('note__formules_id', $noteEtudiantData['note__formules_id'])
                    ->first();

                if ($existingNote) {
                    $existingNote->note = $noteEtudiantData['note'];
                    $existingNote->save();
                } else {
                    $newNoteEtudiant = new NoteEtudiant();
                    $newNoteEtudiant->modules_id = $noteEtudiantData['modules_id'];
                    $newNoteEtudiant->cours_id = $noteEtudiantData['cours_id'];
                    $newNoteEtudiant->etudiants_id = $noteEtudiantData['etudiants_id'];
                    $newNoteEtudiant->note__formules_id = $noteEtudiantData['note__formules_id'];
                    $newNoteEtudiant->note = $noteEtudiantData['note'];
                    $newNoteEtudiant->save();
                }
            }

        }

        return response()->json(['success' => true]);
    }
}
