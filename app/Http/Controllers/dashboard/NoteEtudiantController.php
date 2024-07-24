<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\FormationModule;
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
    public function index()
    {
        $modules = FormationModuleCoursPersonnel::query()->
        where('personnels_id',Auth::user()->personnel_id)
            ->with([ 'formation_module_cours.formation_module.formation',
                'formation_module_cours.formation_module.module',
                'formation_module_cours.cours' ])
            ->get()  ;
        $note_types = Note_Formule::whereNull('formule')->get();

        return view('dashboard.noteetudiant.index', compact('modules', 'note_types'));
    }

    public function listNoteEnseignant()
    {
        $modules = FormationModuleCoursPersonnel::query()->
        where('personnels_id',Auth::user()->personnel_id)
            ->with([ 'formation_module_cours.formation_module.formation',
                'formation_module_cours.formation_module.module',
                'formation_module_cours.cours' ])
            ->get()  ;
        $note_types = Note_Formule::all();
        return view('dashboard.noteetudiant.listeNoteEnseignant', compact('modules', 'note_types'));
    }

    public function genererNoteEnseignant(Request $request)
    {
        $moduleIdInput = $request->input('module_id');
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

        if (!$formationModuleCoursPersonnel) {
            return response()->json(['error' => 'Module non trouvé'], 404);
        }

        $souscriptions = Souscription::query()
            ->where('formation_module_id', $formationModuleId)
            ->get();

        $etudiantNotes = []; // Initialisation du tableau des notes des étudiants
        $cin = 0;
        foreach ($souscriptions as $souscription) {
            $notes = [];
            $val=[];
            foreach ($typeNotes as $type) {
                $noteResult = null;
                if ($type->formule) {
                    $formule = $type->formule;
                    $valeurs = [];
                    $existeNote = true;
                    $cin ++;

                    preg_match_all('/[a-zA-Z_][a-zA-Z0-9_]*/', $formule, $matches);
                    $nomsVariables = array_unique($matches[0]);

                    foreach ($nomsVariables as $nomsVariable) {
                        $noteActuSelect = Note_Formule::query()->where('slug', $nomsVariable)->first();
                        if (!$noteActuSelect) {
                            $existeNote = false;
                            break;
                        }
                        $noteActu = NoteEtudiant::query()
                            ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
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
                    $val= $valeurs;
                    $valeurs = [];

                } else {
                    $note = NoteEtudiant::query()
                        ->where('formation_module_cours_id', $formationModuleCoursPersonnel->form_mod_cours_id )
                        ->where('etudiants_id', $souscription->etudiants_id)
                        ->where('note__formules_id', $type->id)
                        ->first();

                    $noteResult = $note ? $note->note : null;
                }

                $notes[] = [
                    'id' => $type->id,
                    'note' => $noteResult !== null ? $noteResult : '-',
                    $type->name => $val,
                    'formaule'=>$type->formule
                ];
            }

            $etudiantNotes[] = [
                'id' => $souscription->etudiant->id,
                'nom' => $souscription->etudiant->nom . ' ' . $souscription->etudiant->prenom,
                'note' => $notes
            ];
        }

        $html = view('dashboard.noteetudiant.tableNoteEnseignant', compact('etudiantNotes','typeNotes'))->render();

        return response()->json(['html' => $html,'count' =>$etudiantNotes]);

    }

    public function generateFullTable(Request $request)
    {
        $data = $request->validate([
            'module_id' => 'required|exists:formation_module_cours_personnels,id',
            'note_type_id' => 'required|exists:note__formules,id',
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

        return response()->json(['html' => $html,'etudiants'=>$etudiants,'notes' => $noteEtudiants, 'noteTypes' => $noteTypes]);
    }

    public function saveNotes(Request $request)
    {
        $noteEtudiantsData = json_decode($request->input('noteEtudiants'), true);
        $moduleIdInput = $request->input('souscription');
        $typeNote = $request->input('typeNoteInput');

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
                    $newNoteEtudiant->personnels_id =  Auth::user()->personnel_id;
                    $newNoteEtudiant->note = $noteEtudiantData['note'];
                    $newNoteEtudiant->save();
                }
            }

        }

        return redirect()->route('liste-notes-enseignant')->with('success', 'note ajouté avec succès.');
    }

    public function listeNoteEtudiant(Request $request)
    {
        $formations =  Formation::all();
         $etudiants=[];

        if (isset($_GET['filtre']))
        {
            $nom = $_GET['nom'];
            $formationId = $_GET['formationid'];
            $moduleId = $_GET['moduleid'];

            $formationModule = FormationModule::where('formation_id', $formationId)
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
        $fm = FormationModule::query()->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantselect = Etudiant::find($etudiantId);
        $etudiantNotes = [];

        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $formationModule = FormationModule::where('formation_id', $formationId)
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
        $fm = FormationModule::query()->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantNotes = [];
        $coursNotes = [];
        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $formationModule = FormationModule::where('formation_id', $formationId)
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
                            ->where('formation_module_cours_id', $item->id  )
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
}
