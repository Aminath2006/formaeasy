<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Bulletins;
use App\Models\Coefficient;
use App\Models\Critere_de_validation_formations;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\FormationModuleCoursUE;
use App\Models\Module;
use App\Models\Note_Formule;
use App\Models\NoteEtudiant;
use App\Models\Rang;
use App\Models\Souscription;
use App\Models\UE;
use App\Models\ValidationUeEtudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class NoteEtudiantLMD extends Controller
{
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
        $tabBulletins = Bulletins::where('isdelete', 0);
        $bulletins = [];
        foreach ($tabBulletins as $bulletin)
        {
            $verification = ValidationUeEtudiant::where('bulletins_id',$bulletin->id)->get();
            if (sizeof($verification) == 0)
            {
                $bulletins[]=$bulletin;
            }
        }


        return view('dashboard.noteEtudiantLmd.index', compact('modules', 'note_types','bulletins'));
    }

    public function listNotePourUnEnseignant()
    {
        $modules = FormationModuleCoursPersonnel::query()->
        where('personnels_id',Auth::user()->personnel_id)
            ->where('cloture', 0)
            ->with([ 'formation_module_cours.formation_module.formation',
                'formation_module_cours.formation_module.module',
                'formation_module_cours.cours' ])
            ->get()  ;
        $note_types = Note_Formule::all();
        $bulletins = Bulletins::where('isdelete', false)->get();

        return view('dashboard.noteEtudiantLmd.listeNoteEnseignant', compact('modules', 'note_types','bulletins'));
    }

    public function tableNotePourUnEnseignant(Request $request)
    {
        $moduleIdInput = $request->input('module_id');
        $bulletinId = $request->input('bulletins_id');
        $filtre = $request->input('filtre');
        $TabtypeNotes = Note_Formule::all();
        $typeNotes = $TabtypeNotes->slice(0, $TabtypeNotes->count() - 1);
        // $typeNotes = $TabtypeNotes;
        $formationModuleCoursPersonnel = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module',
            'formation_module_cours.cours',
            'formation_module_cours.formation_module'
        ])->where('cloture', 0)->where('id', $moduleIdInput)->first();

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

            $note = $etudiantNote['note'][sizeof($typeNotes)-1]['note'];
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

        $calculeMoyenne = false;
        $verification = ValidationUeEtudiant::where('bulletins_id',$bulletinId)->get();
        if (sizeof($verification) > 0)
        {
            $calculeMoyenne=true;
        }

        $html = view('dashboard.noteEtudiantLmd.tableNoteEnseignant', compact('etudiantNotes','typeNotes'))->render();

        return response()->json(['html' => $html,'count' => $resultSansMoynne,'calculeMoyenne'=>$calculeMoyenne]);

    }

    public function recupererNoteEtudiantTable(Request $request)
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
        ])->where('cloture', 0)->where('id', $moduleIdInput)->first();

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

        $html = view('dashboard.noteEtudiantLmd.fulltableau', compact('etudiants', 'noteEtudiants', 'noteTypes', 'noteTypeNom'))->render();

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
        ])->where('cloture', 0)->where('id', $moduleIdInput)->first();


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

        return redirect()->route('liste-notes-enseignant-lmd')->with('success', 'note ajouté avec succès.');
    }

    public function calculerMoyenneCours(Request $request)
    {
        $moduleIdInput = $request->input('module_id');
        $bulletinId = $request->input('bulletins_id');
        $typeNotes = Note_Formule::all()->slice(0, -1); // Exclure le dernier élément
        $allNotes = Note_Formule::all();
//        $typeNotes = $allNotes;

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
            if ($rangActu) {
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

        return response()->json(['success' => true,'message'=>'Operation éffectuée avec succes']);
    }
    public function listeNoteEtudiant(Request $request)
    {
        $formations =  Formation::all();
        $etudiants=[];
        $bulletins = Bulletins::all();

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

        return view('dashboard.noteEtudiantLmd.listeNoteEtudiant', compact('formations','etudiants','bulletins'));
    }

    public function genererNotePourUnEtudiant(Request $request)
    {
        $formationId =$request->input('formationidInput');
        $moduleId = $request->input('moduleidInput');
        $etudiantId = $request->input('etudiantId');
        $typeNotes = Note_Formule::all();
        $bulletins = $request->input('bulletins');
        $fm = FormationModule::query()->where('cloture', 0)->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->where('cloture', 0)->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantselect = Etudiant::find($etudiantId);
        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $ues = UE::query()->where('bulletins_id',$bulletins)->get();
        if (sizeof($ues) == 0)
        {
            return Response::json(['success' => false,'message'=>"Il n'y a pas de note disponible pour ce bulletin" ]);
        }

        $totalsCredit = 0;
        $nbrUeValider= 0;
        $moyenne = 0;
        $moyenneExiste = true;
        foreach($ues as $use )
        {
            $dataCourUE = [];


            $fmcues= FormationModuleCoursUE::where('UE_id',$use->id)->where('cloture', 0)->get();
            foreach($fmcues as $fmcue)
            {   $notesCours = [];
                $fmc =  FormationModuleCours::with(['cours','formation_module.formation','formation_module.module'])
                    ->where('id',$fmcue->formation_module_cours_id)
                    ->where('cloture', 0)
                    ->first();
                $coefficients = Coefficient::query()
                    ->where('formation_module_cours_id',$fmcue->formation_module_cours_id)
                    ->first();
                $totalsCredit += intval($coefficients->coefficient);

                foreach ($typeNotes as $key=> $typeNote)
                {
                    if(($key +1) == sizeof($typeNotes))
                    {
                        $moyenne = ValidationUeEtudiant::where([['formation_module_id',$fm->id],
                            ['etudiants_id', $etudiantId],
                            ['note__formules_id', $typeNote->id],
                            ['bulletins_id', $bulletins],
                            ['UE_id',$use->id]
                        ])->first();
                    }else{

                        $note = NoteEtudiant::where([
                            ['formation_module_cours_id', $fmc->id],
                            ['etudiants_id', $etudiantId],
                            ['note__formules_id', $typeNote->id],
                            ['bulletins_id', $bulletins]
                        ])->first();

                        $notesCours[] =[
                            'nom'=> $typeNote->name,
                            'note'=> $note ? $note->note : '-'
                        ];

                    }

                }

                $dataCourUE[]=[
                    'id'=>$fmc->id,
                    'fmc'=> $fmc->cours->nom,
                    'coefficients'=> $coefficients->coefficient,
                    'note'=> $notesCours

                ];
            }

            if ($moyenne)
            {
                $moyenne->etat == 'valider' ?  $nbrUeValider ++ : '-' ;
                $moyenneExiste = false;
            }

            $dataUes [] = [
                'id'=>$use->id,
                'ueNom'=>$use->nom,
                'cours'=> $dataCourUE,
                'moyenne'=> $moyenne?  $moyenne->note : '-',
                'etat'=>$moyenne?  $moyenne->etat : '-'
            ];
        }

        $decisionJury='Non valider' ;

        if (!$moyenneExiste)
        {
            $pourcentageValidation = ($nbrUeValider / sizeof($ues)) * 100;

            if ($pourcentageValidation >= 50 && $pourcentageValidation <= 78) {
                $decisionJury = 'validation partielle';
            } elseif ($pourcentageValidation == 100) {
                $decisionJury = 'valider';
            } else {
                $decisionJury = 'non validé';  // Optionnel : ajouter une condition par défaut
            }

        }else{
            $decisionJury = '-';
        }

        // $typenote = $typeNotes[sizeof($typeNotes)-2] ;

        $html = view('dashboard.noteEtudiantLmd.tableNoteEtudiant', compact('dataUes','decisionJury','typeNotes'))->render();
        return Response::json(['html' => $html, 'success' => true,'retour'=>$dataUes ]);

    }

    public function lancerCalculeMoyenneGenerale()
    {
        $formations = Formation::all();
        $bulletins = Bulletins::all();

        if (isset($_POST['calcule']))
        {
            $formationId = $_POST['formationid'];
            $moduleId = $_POST['moduleid'];
            $bulletins = $_POST['bulletins'];

            // Vérification des entrées
            if (!$formationId || !$moduleId || !$bulletins) {
                return redirect()->route('lancer-calcule-moyenne-lmd')->with('error', 'Données manquantes.');
            }

            $ues = UE::where('bulletins_id', $bulletins)->get();

            if (sizeof($ues) == 0)
            {
                return redirect()->route('lancer-calcule-moyenne-lmd')->with('error', "Il n'y a pas de note disponible pour ce bulletin");
            }

            $typeNotes = Note_Formule::all();
            $critere = Critere_de_validation_formations::where('formations_id', $formationId)->first();

            if (!$critere) {
                return redirect()->route('lancer-calcule-moyenne-lmd')->with('error', "Il n'y a pas de Critère Pour Cette formation");
            }
            $formationModule = FormationModule::where('formation_id', $formationId)
                ->where('module_id', $moduleId)
                ->with(['souscriptions.etudiant'])
                ->get();

            $etudiants = [];
            foreach ($formationModule as $fm) {
                foreach ($fm->souscriptions as $souscription) {
                    $etudiants[] = $souscription->etudiant;
                }
            }

            foreach($ues as $use )
            {
                $fmcues = FormationModuleCoursUE::where('UE_id', $use->id)->where('cloture', 0)->get();
                $dataCourUE = [];
                $totalsCredit = 0;
                if (!$fmcues) {
                    return redirect()->route('lancer-calcule-moyenne-lmd')
                        ->with('error', "Veuillez associer des cours à " . $use->nom);
                }
                foreach($fmcues as $fmcue)
                {
                    $fmc = FormationModuleCours::with(['cours', 'formation_module.formation', 'formation_module.module'])
                        ->where('cloture', 0)
                        ->where('id', $fmcue->formation_module_cours_id)
                        ->first();
                    $coefficients = Coefficient::where('formation_module_cours_id', $fmcue->formation_module_cours_id)->first();
                    if (!$coefficients) {
                        return redirect()->route('lancer-calcule-moyenne-lmd')
                            ->with('error', "Veuillez associer un coefficient au cours " . $fmc->cours->nom);
                    }
                    $totalsCredit += intval($coefficients->coefficient);
                    $dataCourUE[] = [
                        'id' => $fmc->id,
                        'fmc' => $fmc->cours->nom,
                        'coefficients' => $coefficients->coefficient,
                    ];
                }
                $dataUes[] = [
                    'id' => $use->id,
                    'ueNom' => $use->nom,
                    'cours' => $dataCourUE,
                    'coefficients' => $totalsCredit
                ];
            }


            foreach ($etudiants as $etudiant)
            {
                $tabData = [];
                foreach ($dataUes as $dataUe)
                {
                    $tabcoursNote=[];
                    $totaleNoteUe = 0;
                    foreach ($dataUe['cours'] as $cours)
                    {
                        $note = NoteEtudiant::where([
                            ['formation_module_cours_id', $cours['id']],
                            ['etudiants_id', $etudiant->id],
                            ['note__formules_id', $typeNotes[sizeof($typeNotes)-2]->id],
                            ['bulletins_id', $bulletins]
                        ])->first();

                        if ($note) {
                            $noteCoefficier = $note->note * $cours['coefficients'];
                            $totaleNoteUe += $noteCoefficier;
                        }else{
                            return redirect()->route('lancer-calcule-moyenne-lmd')->with('error', 'Toute les notes ne sont pas encore disponible.');
                        }

                        $tabcoursNote[]=[
                            'note'=> $note->note,
                            'notecoeff'=>$noteCoefficier,
                            'coeff'=>$cours['coefficients'],
                            'coursNom'=>$cours['fmc']
                        ] ;
                    }
                    $moyenneUe = $totaleNoteUe / $dataUe['coefficients'];
                    $validation = ($moyenneUe >= $critere->moyenne) ? 'valider' : 'non valider';
                    $tabData[]=[
                        'ue'=>$dataUe['ueNom'],
                        'totaleNoteUe' => $totaleNoteUe ,
                        'moyenne'=>$moyenneUe,
                        'validation'=>$validation,
                        'cours'=>$tabcoursNote
                    ];
                    $ValidationUeEtudiant = ValidationUeEtudiant::where([
                        ['formation_module_id', $formationModule[0]->id],
                        ['etudiants_id', $etudiant->id],
                        ['note__formules_id', $typeNotes[sizeof($typeNotes)-1]->id],
                        ['bulletins_id', $bulletins],
                        ['UE_id',$dataUe['id']]
                    ])->first();

                    if ($ValidationUeEtudiant) {
                        $ValidationUeEtudiant->etat = $validation;
                        $ValidationUeEtudiant->note = $moyenneUe;
                        $ValidationUeEtudiant->save();
                    } else {
                        ValidationUeEtudiant::create([
                            'formation_module_id' => $formationModule[0]->id,
                            'etudiants_id' => $etudiant->id,
                            'note__formules_id' => $typeNotes[sizeof($typeNotes)-1]->id,
                            'bulletins_id' => $bulletins,
                            'etat' => $validation,
                            'UE_id' => $dataUe['id'],
                            'note' => $moyenneUe
                        ]);
                    }
                }
                $tabEtudiants[]=[
                    'id'=>$etudiant->id,
                    'ue'=>$tabData,
                    'formationModule'=>$formationModule[0]->id,
                ];
            }

            return redirect()->route('lancer-calcule-moyenne-lmd')->with('success', 'Moyenne calculée avec succès.');
        }

        return view('dashboard.noteEtudiantLmd.lancerCalculeMoyenne', compact('formations', 'bulletins'));
    }


    public function affichezNoteEtudiant(Request $request){
        $formationId =$_GET['formationidInput'];
        $moduleId = $_GET['moduleidInput'];
        $etudiantId = $_GET['etudiantId'];
        $typeNotes = Note_Formule::all();
        $fm = FormationModule::query()->where('cloture', 0)->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->where('cloture', 0)->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantselect = Etudiant::find($etudiantId);
        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $bulletins = Bulletins::where('isdelete', false)->get();

        return view('dashboard.noteEtudiantLmd.noteEtudiant',
            compact('formation','module','typeNotes','etudiantselect','bulletins'));
    }

    public function affichezNoteEtudiantFormationModule(Request $request)
    {

        if (Auth::user()->etudiant_id === 0 || Auth::user()->etudiant_id == null){
            notify()->error('Vous N\'êtes pas Un etudiant ' , 'Page Non Accessible');
            return redirect()->back();
        }
        // Récupération des données de souscription liées aux modules de formation
        $donnees = Souscription::query()
            ->where('etudiants_id', Auth::user()->etudiant_id)
            ->with('formation_module.formation')
            ->with('formation_module.module')
            ->get();
        // Préparer les données pour la vue PDF
        $fm = [];
        foreach ($donnees as $donne) {
            if ($donne->formation_module->formation->cloture === 0) {
                $fm[] = [
                    'fmod' => $donne->formation_module->formation->nom . ' | ' . $donne->formation_module->module->nom,
                    'id' => $donne->formation_module->id,
                    'f_id' => $donne->formation_module->formation->id,
                    'm_id' => $donne->formation_module->module->id,
                ];
            }
        }

        $etudiantId = Auth::user()->etudiant_id;
        $typeNotes = Note_Formule::all();
        $etudiantselect = Etudiant::find($etudiantId);
        $bulletins = Bulletins::where('isdelete', false)->get();

        return view('dashboard.noteEtudiantLmd.noteEtudiantFormationModule',
            compact('fm', 'typeNotes', 'etudiantId', 'etudiantselect', 'bulletins'));
    }
}
