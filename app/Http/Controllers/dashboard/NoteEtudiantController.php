<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Bulletins;
use App\Models\Coefficient;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\Rang;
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
use Ramsey\Uuid\Type\Integer;

class NoteEtudiantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ajouter-note')->only(['create', 'store']);
    }

    public function index()
    {
        $modules = FormationModuleCoursPersonnel::query()
            ->where('cloture', 0)
            ->where('personnels_id',Auth::user()->personnel_id)
            ->with([ 'formation_module_cours.formation_module.formation',
                'formation_module_cours.formation_module.module',
                'formation_module_cours.cours' ])
            ->get()  ;
        $note_types = Note_Formule::whereNull('formule')->get();
        $bulletins = Bulletins::where('isdelete', false)->get();
        return view('dashboard.noteetudiant.index', compact('modules', 'note_types','bulletins'));
    }

    public function listNoteEnseignant()
    {
        $modules = FormationModuleCoursPersonnel::query()
            ->where('cloture', 0)
            ->where('personnels_id',Auth::user()->personnel_id)
            ->with([ 'formation_module_cours.formation_module.formation',
                'formation_module_cours.formation_module.module',
                'formation_module_cours.cours' ])
            ->get()  ;
        $note_types = Note_Formule::all();
        $bulletins = Bulletins::where('isdelete', false)->get();
        return view('dashboard.noteetudiant.listeNoteEnseignant', compact('modules', 'note_types','bulletins'));
    }

    public function genererNoteEnseignant(Request $request)
    {
        $moduleIdInput = $request->input('module_id');
        $bulletinId = $request->input('bulletins_id');
        $filtre = $request->input('filtre');
        $TabtypeNotes = Note_Formule::all();
        $typeNotes = $TabtypeNotes->slice(0, $TabtypeNotes->count() - 1);
        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module',
            'formation_module_cours.cours',
            'formation_module_cours.formation_module'
        ])->where('id', $moduleIdInput)->first();

        if ($formationModuleCoursPersonnel) {
            $formationId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->formation->id;
            $moduleId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->module->id;
            $coursId = $formationModuleCoursPersonnel->formation_module_cours->cours->id;
            $formationModuleId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->id;
        }

        if (!$formationModuleCoursPersonnel) {
            return response()->json(['error' => 'Module non trouvé'], 404);
        }

        $souscriptions = Souscription::query()
            ->where('formation_module_id', $formationModuleId)
            ->get();

        $etudiantNotes = []; // Initialisation du tableau des notes des étudiants
        $cin = 0;
        $tabRang = [] ;
        $coefficients = Coefficient::query()
            ->where('formation_module_cours_id',$formationModuleCoursPersonnel->form_mod_cours_id)
            ->first();
        foreach ($souscriptions as $souscription) {
            $notes = [];
            $val=[];

            $rang = Rang::query()
                ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
                ->where('etudiants_id', $souscription->etudiants_id)
                ->where('bulletins_id',  $bulletinId)
                ->first();
            foreach ($typeNotes as $type) {
                $noteResult = null;
                if ($type->formule) {
                    if ($rang)
                    {
                        $note = NoteEtudiant::query()
                            ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
                            ->where('etudiants_id', $souscription->etudiants_id)
                            ->where('note__formules_id', $type->id)
                            ->where('bulletins_id',  $bulletinId)
                            ->first();

                        $noteResult = $note ? $note->note : null;

                    }

                    if ($type->formule === 'coefficients' )
                    {
                        $noteResult = $coefficients->coefficient;
                    }

                } else {
                    $note = NoteEtudiant::query()
                        ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
                        ->where('etudiants_id', $souscription->etudiants_id)
                        ->where('note__formules_id', $type->id)
                        ->where('bulletins_id',  $bulletinId)
                        ->first();

                    $noteResult = $note ? $note->note : null;
                }

                $notes[] = [
                    'id' => $type->id,
                    'note' => $noteResult !== null ? $noteResult : '-',
                    'formaule'=>$type->formule
                ];
            }

            $etudiantNotes[] = [
                'id' => $souscription->etudiant->id,
                'nom' => $souscription->etudiant->nom . ' ' . $souscription->etudiant->prenom,
                'note' => $notes,
                'rang'=> $rang,
            ];
        }

        $resultAvecMoynne = [];
        $resultSansMoynne = [];
        foreach ($etudiantNotes as $etudiantNote) {

            $note = $etudiantNote['note'][sizeof($typeNotes)-3]['note'];
            if($note < intval($coefficients->moyenne) )
            {
                $resultAvecMoynne []= $etudiantNote;
            }else{
                $resultSansMoynne []= $etudiantNote;
            }

        }

        if ($filtre == 2)
        {
            $etudiantNotes = $resultSansMoynne;
        }elseif ($filtre == 1)
        {
            $etudiantNotes = $resultAvecMoynne;
        }

        $html = view('dashboard.noteetudiant.tableNoteEnseignant', compact('etudiantNotes','typeNotes'))->render();

        return response()->json(['html' => $html,'count' => $resultSansMoynne]);

    }

    public function generateFullTable(Request $request)
    {
        $data = $request->validate([
            'module_id' => 'required|exists:formation_module_cours_personnels,id',
            'note_type_id' => 'required|exists:note__formules,id',
            'bulletins_id' => 'required|exists:bulletins,id',
        ]);

        $moduleIdInput = $data['module_id'];
        $noteTypeId = $data['note_type_id'];
        $typeNotes = Note_Formule::all();

        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module',
            'formation_module_cours.cours',
            'formation_module_cours.formation_module'
        ])->where('id', $moduleIdInput)->first();

        if ($formationModuleCoursPersonnel) {
            $formationId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->formation->id;
            $moduleId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->module->id;
            $coursId = $formationModuleCoursPersonnel->formation_module_cours->cours->id;
            $formationModuleId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->id;
        }

        $etudiantdata = Souscription::query()
            ->where('formation_module_id', $formationModuleId)
            ->pluck('etudiants_id')->toArray();

        $etudiants = Etudiant::whereIn('id', $etudiantdata)->get();

        $noteTypes = Note_Formule::where('id', $noteTypeId)->get();

        $noteTypeNom = Note_Formule::where('id', $noteTypeId)->pluck('name')->first();
        $noteEtudiants = [];
        foreach ($etudiants as $etudiant)
        {
            $noteEtudiant = NoteEtudiant::query()->where('etudiants_id', $etudiant->id)
                ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
                ->where('note__formules_id', $noteTypeId)
                ->where('bulletins_id',  $data['bulletins_id'])
                ->where('personnels_id', Auth::user()->personnel_id)
                ->get()
            ;
            $noteEtudiants[] = [
                'id' => $etudiant->id,
                'nom' => $etudiant->nom,
                'note' => sizeof($noteEtudiant)> 0 ? $noteEtudiant->first()->note : '-',
            ];

        }

        $html = view('dashboard.noteetudiant.fulltableau', compact('etudiants', 'noteEtudiants', 'noteTypes', 'noteTypeNom'))->render();

        return response()->json(['html' => $html,'etudiants'=>$etudiants,'notes' => $noteEtudiants, 'noteTypes' => $data]);
    }

    public function saveNotes(Request $request)
    {
        $noteEtudiantsData = json_decode($request->input('noteEtudiants'), true);
        $moduleIdInput = $request->input('souscription');
        $typeNote = $request->input('typeNoteInput');
        $bulletinsIdInput = $request->input('bulletinsIdInput');

        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module',
            'formation_module_cours.cours',
            'formation_module_cours.formation_module'
        ])->where('id', $moduleIdInput)->first();


        foreach ($noteEtudiantsData as $noteEtudiantData) {
            if ($noteEtudiantData['note'] !=='' && $noteEtudiantData['note'] !== null && $noteEtudiantData['note'] !== '-')
            {
                // Vérifier si une note étudiante existe déjà
                $existingNote = NoteEtudiant::query()
                    ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
                    ->where('etudiants_id', $noteEtudiantData['id'])
                    ->where('bulletins_id',  $bulletinsIdInput)
                    ->where('note__formules_id', $typeNote)
                    ->first();

                if ($existingNote) {
                    $existingNote->note = $noteEtudiantData['note'];
                    $existingNote->save();
                } else {
                    $newNoteEtudiant = new NoteEtudiant();
                    $newNoteEtudiant->formation_module_cours_id =  $formationModuleCoursPersonnel->form_mod_cours_id;
                    $newNoteEtudiant->etudiants_id = $noteEtudiantData['id'];
                    $newNoteEtudiant->note__formules_id = $typeNote;
                    $newNoteEtudiant->bulletins_id = $bulletinsIdInput;
                    $newNoteEtudiant->personnels_id =  Auth::user()->personnel_id;
                    $newNoteEtudiant->note = $noteEtudiantData['note'];
                    $newNoteEtudiant->save();
                }
            }

        }
                notify()->success('note ajouté avec succès.', 'Succès');


        return redirect()->route('liste-notes-enseignant');
    }

    public function listeNoteEtudiant(Request $request)
    {
        $formations =  Formation::where('cloture',0)->get();
         $etudiants=[];

        if (isset($_GET['filtre']))
        {
            $nom = $_GET['nom'];
            $formationId = $_GET['formationid'];
            $moduleId = $_GET['moduleid'];

            $formationModule = FormationModule::where('formation_id', $formationId)
                ->where('cloture', 0)
                ->where('module_id', $moduleId)
                ->with(['souscriptions.etudiant']) // Charger les souscriptions et les étudiants associés
                ->get();

            foreach ($formationModule as $fm) {
                foreach ($fm->souscriptions as $souscription) {
                    $etudiants[] = $souscription->etudiant;
                }
            }

            if (isset($nom)) {
                $etudiants = array_filter($etudiants, function ($etudiant) use ($nom) {
                    return stripos($etudiant->nom, $nom) === 0 || stripos($etudiant->prenom, $nom) === 0;
                });
            }
        }

        return view('dashboard.noteetudiant.listeNoteEtudiant', compact('formations','etudiants'));
    }
    public function genererNoteEtudiant(Request $request)
    {
        $formationId = $_GET['formationidInput'];
        $moduleId = $_GET['moduleidInput'];
        $etudiantId = $_GET['etudiantId'];
        $typeNotes = Note_Formule::all();
        $fm = FormationModule::query()->where('cloture', 0)->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->where('cloture', 0)->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantselect = Etudiant::find($etudiantId);
        $etudiantNotes = [];

        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $formationModule = FormationModule::where('formation_id', $formationId)
            ->where('cloture', 0)
            ->where('module_id', $moduleId)
            ->with(['souscriptions.etudiant'])
            ->get();

        foreach ($formationModule as $fm) {
            foreach ($fm->souscriptions as $souscription) {
                $etudiants[] = $souscription->etudiant;
            }
        }

        $isNoteExiste = true;

        foreach ($etudiants as $etudiant)
        {
            $coursNotes = [];
            foreach ($fMC as $item)
            {
                $notes = [];
                foreach ($typeNotes as $type) {
                    $noteResult = null;
                    if ($type->formule != null)  {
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
                                ->where('formation_module_cours_id', $item->id )
                                ->where('etudiants_id', $etudiant->id)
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
                            ->where('formation_module_cours_id', $item->id  )
                            ->where('etudiants_id', $etudiant->id)
                            ->where('note__formules_id', $type->id)
                            ->first();

                        $noteResult = $note ? $note->note : null;
                    }

                    if (!$noteResult) {
                        $isNoteExiste = false;
                    }

                    $notes[] = [
                        'id' => $type->id,
                        'note' => $noteResult !== null ? number_format($noteResult, 2) : '-'
                    ];
                }

                $coursNotes[] = [
                    'nom' => $item->cours->nom ,
                    'note' => $notes
                ];

            }

            $etudiantNotes[]=[
                'id' => $etudiant->id,
                'nom'=> $etudiant->nom .' '.$etudiant->prenom,
                '$coursNotes' => $coursNotes
            ];
        }

        $tabMoyenneGenerale = [];
        $currentMoyen  = null;
        $currentMoyenneGenerale = null;


        if ($isNoteExiste)
        {
            foreach ($etudiantNotes as $notes)
            {
                $moyenneGenerale = 0;
                foreach ($notes['$coursNotes'] as $notecours)
                {
                    $moyenneGenerale =  $moyenneGenerale + $notecours['note'][sizeof($typeNotes)-1]['note'];
                }
                $moyenneGenerale = $moyenneGenerale/sizeof($fMC);
                $tabMoyenneGenerale[] = [
                    'id'=> $notes['id'],
                    'moyenne'=>number_format($moyenneGenerale, 2)
                ];
            }
            usort($tabMoyenneGenerale, function ($a, $b) {
                return $b['moyenne'] <=> $a['moyenne']; // <=> opérateur pour comparer les nombres
            });
            $rang = 1;
            $prevMoyenne = null;
            foreach ($tabMoyenneGenerale as &$etudiant) {
                if ($prevMoyenne !== null && $etudiant['moyenne'] < $prevMoyenne) {
                    $rang++;
                }
                $etudiant['rang'] = $rang;
                $prevMoyenne = $etudiant['moyenne'];
            }

            foreach ($tabMoyenneGenerale as $donnees) {
                if ($donnees['id'] == $etudiantId) {
                    $currentMoyenneGenerale = $donnees;
                    break;
                }
            }

        }

        foreach ($etudiantNotes as $donnees) {
            if ($donnees['id'] == $etudiantId) {
                $currentMoyen = $donnees['$coursNotes'];
                break;
            }
        }

        return view('dashboard.noteetudiant.noteEtudiant',
            compact('currentMoyen','currentMoyenneGenerale','formation','module','typeNotes','etudiantselect'));
    }
    public function noteEtudiant($id)
    {
        $modules = Souscription::query()->with(['module', 'formation', 'etudiant'])->where('etudiants_id',$id)->get();
        $etudiant = Etudiant::find($id);
        return view('dashboard.noteetudiant.noteEtudiant',compact('modules','etudiant'));
    }

    public function genererRangEtudiant($formationId,$moduleId)
    {
        $etudiants = [];
        $typeNotes = Note_Formule::all();
        $fm = FormationModule::query()->where('cloture', 0)->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->where('cloture', 0)->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantNotes = [];
        $coursNotes = [];
        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $formationModule = FormationModule::where('formation_id', $formationId)
            ->where('cloture', 0)
            ->where('module_id', $moduleId)
            ->with(['souscriptions.etudiant'])
            ->get();

        foreach ($formationModule as $fm) {
            foreach ($fm->souscriptions as $souscription) {
                $etudiants[] = $souscription->etudiant;
            }
        }

        foreach ($etudiants as $etudiant)
        {
            foreach ($fMC as $item)
            {
                $notes = [];
                foreach ($typeNotes as $type) {
                    $noteResult = null;
                    if ($type->formule != null)  {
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
                                ->where('formation_module_cours_id', $item->id )
                                ->where('etudiants_id', $etudiant->id)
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
                            ->where('formation_module_cours_id', $item->id )
                            ->where('etudiants_id', $etudiant->id)
                            ->where('note__formules_id', $type->id)
                            ->first();

                        $noteResult = $note ? $note->note : null;
                    }

                    $notes[] = [
                        'id' => $type->id,
                        'note' => $noteResult !== null ? $noteResult : '-'
                    ];
                }

                $coursNotes[] = [
                    'nom' => $item->cours->nom ,
                    'note' => $notes
                ];

            }

            $etudiantNotes[]=[
                'id' => $etudiant->id,
                '$coursNotes' => $coursNotes
            ];
        }

        return $etudiantNotes;




        $sortedMoyennes = $tabMoyenneGenerale;

        arsort($sortedMoyennes);

        $rang = 1;
        $prevMoyenne = null;
        foreach ($sortedMoyennes as $etudiantId => $moyenne) {
            if ($prevMoyenne !== null && $moyenne < $prevMoyenne) {
                $rang++;
            }
            $tabMoyenneGenerale[$etudiantId] = [
                'moyenne' => $moyenne,
                'rang' => $rang,
            ];
            $prevMoyenne = $moyenne;
        }

    }

    public function calculerMoyenneCours(Request $request)
    {
        $moduleIdInput = $request->input('module_id');
        $bulletinId = $request->input('bulletins_id');
        $typeNotes = Note_Formule::all()->slice(0, -3); // Exclure le dernier élément
        $allNotes = Note_Formule::all();

        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module',
            'formation_module_cours.cours',
            'formation_module_cours.formation_module'
        ])->find($moduleIdInput);

        if (!$formationModuleCoursPersonnel) {
            return response()->json(['error' => 'Module non trouvé'], 404);
        }

        $formationModuleId = $formationModuleCoursPersonnel->formation_module_cours->formation_module->id;

        $souscriptions = Souscription::where('formation_module_id', $formationModuleId)->get();
        $etudiantNotes = [];

        foreach ($souscriptions as $souscription) {
            $notes = [];
            foreach ($typeNotes as $type) {
                $noteResult = null;
                $valeurs = [];

                if ($type->formule) {
                    $formule = $type->formule;
                    preg_match_all('/[a-zA-Z_][a-zA-Z0-9_]*/', $formule, $matches);
                    $nomsVariables = array_unique($matches[0]);

                    $existeNote = true;
                    foreach ($nomsVariables as $nomsVariable) {
                        $noteActuSelect = Note_Formule::where('slug', $nomsVariable)->first();
                        if (!$noteActuSelect) {
                            return response()->json(['success' => false,'message' => 'Toute les notes ne sont pas renseignées']);
                        }

                        $noteActu = NoteEtudiant::where([
                            ['formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id],
                            ['etudiants_id', $souscription->etudiants_id],
                            ['note__formules_id', $noteActuSelect->id],
                            ['bulletins_id', $bulletinId]
                        ])->first();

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
                            // S'assurer que les formules sont sécurisées ou utilisez une bibliothèque d'évaluation
                            $noteResult = eval("return $formule;");
                        } catch (\Exception $e) {
                            return response()->json(['success' => false,'message' => 'Erreur lors du calcul de la note']);
                        }
                    } else {
                        return response()->json(['success' => false,'message' => 'Les notes ne sont pas toutes renseignées']);
                    }

                    $existingNote = NoteEtudiant::where([
                        ['formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id],
                        ['etudiants_id', $souscription->etudiants_id],
                        ['bulletins_id', $bulletinId],
                        ['note__formules_id', $type->id]
                    ])->first();

                    if ($existingNote) {
                        $existingNote->note = $noteResult;
                        $existingNote->save();
                    } else {
                        NoteEtudiant::create([
                            'formation_module_cours_id' => $formationModuleCoursPersonnel->form_mod_cours_id,
                            'etudiants_id' => $souscription->etudiants_id,
                            'note__formules_id' => $type->id,
                            'bulletins_id' => $bulletinId,
                            'personnels_id' => Auth::user()->personnel_id,
                            'note' => $noteResult
                        ]);
                    }
                } else {
                    $note = NoteEtudiant::where([
                        ['formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id],
                        ['etudiants_id', $souscription->etudiants_id],
                        ['note__formules_id', $type->id],
                        ['bulletins_id', $bulletinId]
                    ])->first();

                    $noteResult = $note ? $note->note : null;
                }

                $notes[] = [
                    'id' => $type->id,
                    'note' => $noteResult !== null ? $noteResult : '-',
                    'formaule' => $type->formule
                ];
            }

            $etudiantNotes[] = [
                'id' => $souscription->etudiant->id,
                'nom' => $souscription->etudiant->nom . ' ' . $souscription->etudiant->prenom,
                'note' => $notes
            ];
        }

        // Calcul des moyennes et mentions
        $moyenneCours = [];
        $seuilsMentions = [
            ['mention' => 'Très bien', 'min' => 16, 'max' => 20],
            ['mention' => 'Bien', 'min' => 14, 'max' => 16],
            ['mention' => 'Assez bien', 'min' => 12, 'max' => 14],
            ['mention' => 'Passable', 'min' => 10, 'max' => 12],
            ['mention' => 'Insuffisant', 'min' => 0, 'max' => 10]
        ];
        foreach ($souscriptions as $souscription) {
            $note = NoteEtudiant::where([
                ['formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id],
                ['etudiants_id', $souscription->etudiants_id],
                ['note__formules_id', $typeNotes->last()->id],
                ['bulletins_id', $bulletinId]
            ])->first();

            $mention = null;
            if ($note) {
                foreach ($seuilsMentions as $seuil) {
                    if ($note->note >= $seuil['min'] && $note->note < $seuil['max']) {
                        $mention = $seuil['mention'];
                        break;
                    }
                }
            }

            $moyenneCours[] = [
                'id' => $souscription->etudiants_id,
                'note' => $note ? $note->note : null,
                'mention' => $mention
            ];
        }

        usort($moyenneCours, fn($a, $b) => $b['note'] <=> $a['note']);

        $rang = 1;
        $prevMoyenne = null;
        $countSameRank = 0; // Compteur pour les exæquo

        foreach ($moyenneCours as &$moyenneCour) {
            if ($prevMoyenne !== null && $moyenneCour['note'] == $prevMoyenne) {
                $moyenneCour['rang'] = $rang; // Attribuer le même rang pour les exæquo
                $countSameRank++; // Compter combien d'exæquo ont la même note
            } else {
                // Nouvelle moyenne, donc le rang doit être mis à jour
                $rang += $countSameRank; // Ajouter le nombre d'exæquo au rang précédent
                $countSameRank = 1; // Réinitialiser le compteur pour le nouveau rang
                $moyenneCour['rang'] = $rang;
            }
            $prevMoyenne = $moyenneCour['note'];
        }

        //rang

        foreach ($moyenneCours as $moyenne)
        {
            $rangActu = Rang::where([
                ['formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id],
                ['etudiants_id', $moyenne['id']],
                ['bulletins_id', $bulletinId]
            ])->first();

            if ($rangActu)
            {
                $rangActu->rangs = $moyenne['rang'];
                $rangActu->mention = $moyenne['mention'];
                $rangActu->save();
            } else {
                Rang::create([
                    'formation_module_cours_id' => $formationModuleCoursPersonnel->form_mod_cours_id,
                    'etudiants_id' => $moyenne['id'],
                    'rangs' => $moyenne['rang'],
                    'mention' => $moyenne['mention'],
                    'bulletins_id' => $bulletinId
                ]);
            }
        }

        //calcule de la moyenne coéficier
        $coefficients = Coefficient::query()
            ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id)
            ->first();

// Vérifier que le coefficient existe
        if (!$coefficients) {
            throw new Exception("Coefficient non trouvé pour le module de formation.");
        }

// Associer les coefficients pour une recherche rapide
        $coefficientValue = intval($coefficients->coefficient);

// Initialiser un tableau pour stocker les résultats
        $results = [];

// Calculer la note pondérée pour chaque étudiant et mettre à jour $moyenneCours
        foreach ($moyenneCours as &$moyenneCour) {
            $etudiantId = $moyenneCour['id'];
            $note = $moyenneCour['note'];

            // Calcul de la note pondérée
            $noteResult = $note * $coefficientValue;

            // Ajouter la note pondérée au tableau $moyenneCours
            $moyenneCour['coefficient'] = $noteResult;

            // Vérifier si la note existe déjà
            $existingNote = NoteEtudiant::where([
                ['formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id],
                ['etudiants_id', $etudiantId],
                ['note__formules_id', $allNotes[sizeof($allNotes)-2]->id],
                ['bulletins_id', $bulletinId]
            ])->first();

            if ($existingNote) {
                // Mise à jour de la note existante
                $existingNote->note = $noteResult;
                $existingNote->save();
            } else {
                // Création d'une nouvelle note
                NoteEtudiant::create([
                    'formation_module_cours_id' => $formationModuleCoursPersonnel->form_mod_cours_id,
                    'etudiants_id' => $etudiantId,
                    'note__formules_id' => $allNotes[sizeof($allNotes)-2]->id,
                    'bulletins_id' => $bulletinId,
                    'personnels_id' => Auth::user()->personnel_id,
                    'note' => $noteResult
                ]);
            }

            // Ajouter le résultat au tableau des résultats pour l'affichage en JSON
            $results[] = $moyenneCour;
        }

        return response()->json(['success' => true,'message'=>'Operation éffectuée avec succes', 'count' => $results,'rang'=>$moyenneCours,'notecoef'=>$allNotes[sizeof($allNotes)-2]->name]);
    }

}
