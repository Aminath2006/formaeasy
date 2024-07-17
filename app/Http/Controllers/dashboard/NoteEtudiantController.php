<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\FormationModuleCours;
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

    /**
     * Show the form for creating a new resource.
     */
    public function listNoteEnseignant()
    {
        $modules = FormationModuleCoursPersonnel::query()->with(['module','formation','cours'])->where('personnel_id',Auth::user()->personnel_id)->get()  ;
        $note_types = Note_Formule::all();
        return view('dashboard.noteetudiant.listeNoteEnseignant', compact('modules', 'note_types'));
    }

    public function genererNoteEnseignant(Request $request)
    {
        $moduleId = $request->input('module_id');
        $typeNotes = Note_Formule::all();
        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::find($moduleId);

        if (!$formationModuleCoursPersonnel) {
            return response()->json(['error' => 'Module non trouvé'], 404);
        }

        $module = Module::find($formationModuleCoursPersonnel->module_id);
        $souscriptions = Souscription::query()->with(['module', 'formation', 'etudiant'])
            ->where('formation_id', $formationModuleCoursPersonnel->formation_id)
            ->where('modules_id', $formationModuleCoursPersonnel->module_id)
            ->get();

        $etudiantNotes = []; // Initialisation du tableau des notes des étudiants

        foreach ($souscriptions as $souscription) {
            $notes = [];
            foreach ($typeNotes as $type) {
                $noteResult = null;
                if ($type->formule) {
                    $formule = $type->formule;
                    $valeurs = [];
                    $existeNote = true;

                    preg_match_all('/[a-zA-Z_][a-zA-Z0-9_]*/', $formule, $matches);
                    $nomsVariables = array_unique($matches[0]);

                    foreach ($nomsVariables as $nomsVariable) {
                        $noteActuSelect = Note_Formule::query()->where('slug', $nomsVariable)->first();
                        if (!$noteActuSelect) {
                            $existeNote = false;
                            break;
                        }
                        $noteActu = NoteEtudiant::query()
                            ->where('formation_module_cours_personnels_id', $moduleId)
                            ->where('etudiants_id', $souscription->etudiants_id)
                            ->where('note__formules_id', $noteActuSelect->id)
                            ->first();

                        if (!$noteActu || !$noteActu->note) {
                            $existeNote = false;
                            break;
                        }

                        $valeurs[$nomsVariable] = $noteActu->note;
                    }

                    if ($existeNote) {
                        foreach ($valeurs as $nom => $valeur) {
                            $formule = str_replace($nom, $valeur, $formule);
                        }

                        try {
                            eval("\$noteResult = $formule;");
                        } catch (\Exception $e) {
                            $noteResult = null;
                        }
                    }

                } else {
                    $note = NoteEtudiant::query()
                        ->where('formation_module_cours_personnels_id', $moduleId)
                        ->where('etudiants_id', $souscription->etudiants_id)
                        ->where('note__formules_id', $type->id)
                        ->first();

                    $noteResult = $note ? $note->note : null;
                }

                $notes[] = [
                    'id' => $type->id,
                    'note' => $noteResult !== null ? $noteResult : '-'
                ];
            }

            $etudiantNotes[] = [
                'id' => $souscription->etudiant->id,
                'nom' => $souscription->etudiant->nom . ' ' . $souscription->etudiant->prenom,
                'note' => $notes
            ];
        }

        $html = view('dashboard.noteetudiant.tableNoteEnseignant', compact('etudiantNotes','typeNotes'))->render();

        return response()->json(['html' => $html]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function listeNoteEtudiant(Request $request)
    {
        $formations =  Formation::all();
        $etudiants = Etudiant::all();

        return view('dashboard.noteetudiant.listeNoteEtudiant', compact('formations','etudiants'));
    }
    public function genererNoteEtudiant(Request $request)
    {
        $souscription = $request->input('module_id');
        $typeNotes = Note_Formule::all();
        $souscription = Souscription::query()->where('etudiants_id',$souscription)->first();
        $cours = FormationModuleCours::query()->where('module_id',$souscription->modules_id)
            ->where('formation_id',$souscription->formation_id)
            ->get();
        return view('dashboard.noteetudiant.generernoteEtudiant',compact());
    }
    public function noteEtudiant($id)
    {
        $modules = Souscription::query()->with(['module', 'formation', 'etudiant'])->where('etudiants_id',$id)->get();
        $etudiant = Etudiant::find($id);
        return view('dashboard.noteetudiant.noteEtudiant',compact('modules','etudiant'));
    }
    public function generateFullTable(Request $request)
    {
        $data = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'note_type_id' => 'required|exists:note__formules,id',
        ]);

        $moduleId = $data['module_id'];
        $noteTypeId = $data['note_type_id'];
        $formationCoursModulePersonnel = FormationModuleCoursPersonnel::find($moduleId);

        $etudiantdata = Souscription::query()
            ->where('modules_id', $formationCoursModulePersonnel->module_id)
            ->where('formation_id', $formationCoursModulePersonnel->formation_id)
            ->pluck('etudiants_id')->toArray();

        $etudiants = Etudiant::whereIn('id', $etudiantdata)->get();

        $noteTypes = Note_Formule::where('id', $noteTypeId)->get();

        $noteTypeNom = Note_Formule::where('id', $noteTypeId)->pluck('name')->first();
        $noteEtudiants = [];
        foreach ($etudiants as $etudiant)
        {
            $noteEtudiant = NoteEtudiant::query()->where('etudiants_id', $etudiant->id)
                ->where('formation_module_cours_personnels_id', $moduleId)
                ->where('note__formules_id', $noteTypeId)
                ->get()
            ;
            $noteEtudiants[] = [
                'id' => $etudiant->id,
                'nom' => $etudiant->nom,
                'note' => sizeof($noteEtudiant)> 0 ? $noteEtudiant->first()->note : '-',
            ];

         }

        $html = view('dashboard.noteetudiant.fulltableau', compact('etudiants', 'noteEtudiants', 'noteTypes', 'noteTypeNom'))->render();

        return response()->json(['html' => $html,'etudiants'=>$etudiants,'notes' => $noteEtudiants, 'noteTypes' => $noteTypes]);
    }

    public function saveNotes(Request $request)
    {
        $noteEtudiantsData = json_decode($request->input('noteEtudiants'), true);
        $souscription = $request->input('souscription');
        $typeNote = $request->input('typeNoteInput');

        foreach ($noteEtudiantsData as $noteEtudiantData) {
            if ($noteEtudiantData['note'] !=='' && $noteEtudiantData['note'] !== null && $noteEtudiantData['note'] !== '-')
            {
                // Vérifier si une note étudiante existe déjà
                $existingNote = NoteEtudiant::query()
                    ->where('formation_module_cours_personnels_id', $souscription)
                    ->where('etudiants_id', $noteEtudiantData['id'])
                    ->where('note__formules_id', $typeNote)
                    ->first();

                if ($existingNote) {
                    $existingNote->note = $noteEtudiantData['note'];
                    $existingNote->save();
                } else {
                    $newNoteEtudiant = new NoteEtudiant();
                    $newNoteEtudiant->formation_module_cours_personnels_id = $souscription;
                    $newNoteEtudiant->etudiants_id = $noteEtudiantData['id'];
                    $newNoteEtudiant->note__formules_id = $typeNote;
                    $newNoteEtudiant->note = $noteEtudiantData['note'];
                    $newNoteEtudiant->save();
                }
            }

        }

        return redirect()->route('liste-notes-enseignant')->with('success', 'note ajouté avec succès.');
    }
}
