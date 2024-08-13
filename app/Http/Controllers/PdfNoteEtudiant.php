<?php

namespace App\Http\Controllers;

use App\Models\Bulletins;
use App\Models\Coefficient;
use App\Models\Customize;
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
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class PdfNoteEtudiant extends Controller
{
    public function generatePDF(Request $request)
    {

        $moduleIdInput = $request->input('module_idInput');
        $bulletinId = $request->input('bulletins_idInput');
        $filtre = $request->input('filtreInput');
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

        $coefficients = Coefficient::query()
            ->where('formation_module_cours_id',$formationModuleCoursPersonnel->form_mod_cours_id)
            ->first();

        $souscriptions = Souscription::query()
            ->where('formation_module_id', $formationModuleId)
            ->get();

        $etudiantNotes = []; // Initialisation du tableau des notes des étudiants
        $cin = 0;
        $tabRang = [] ;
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
                    $type->name => $val,
                    'formaule'=>$type->formule

                ];
            }

            $etudiantNotes[] = [
                'id' => $souscription->etudiant->id,
                'nom' => $souscription->etudiant->nom . ' ' . $souscription->etudiant->prenom,
                'note' => $notes,
                'rang'=> $rang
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


        // Génération du PDF
        $pdf = PDF::loadView('pdf.listeNoteCoursEtudiant', [
            'etudiantNotes' => $etudiantNotes,
            'typeNotes' => $typeNotes,
        ])->setPaper('A4', 'landscape'); // 'portrait' ou 'landscape' selon vos besoins

        // Retourner le PDF en réponse
        return $pdf->download('notes_etudiants.pdf');
    }

    public function genererNotePourUnEtudiantLmdPDF(Request $request)
    {

        $formationId =$request->input('formationidInput');
        $moduleId = $request->input('moduleidInput');
        $etudiantId = $request->input('etudiantId');
        $typeNotes = Note_Formule::all();
        $bulletins = $request->input('bulletins');
        $bulletin = Bulletins::find($bulletins);
        $fm = FormationModule::query()->where('formation_id', $formationId)->where('module_id',$moduleId)->first();
        $fMC = FormationModuleCours::query()->with(['cours','formation_module.formation','formation_module.module'])->where('formation_module_id', $fm->id)->get();
        $etudiantselect = Etudiant::find($etudiantId);
        $formation = Formation::find($formationId);
        $module = Module::find($moduleId);
        $ues = UE::query()->where('bulletins_id',$bulletins)->get();
        if (sizeof($ues) == 0)
        {
            return Response::json(['success' => false,'message'=>"Il n'y a pas de note disponible pour ce bulletin",'' ]);
        }

        $totalsCredit = 0;
        $nbrUeValider= 0;
        $moyenne = 0;
        $moyenneExiste = true;
        foreach($ues as $use )
        {
            $dataCourUE = [];


            $fmcues= FormationModuleCoursUE::where('UE_id',$use->id)->get();
            foreach($fmcues as $fmcue)
            {   $notesCours = [];
                $fmc =  FormationModuleCours::with(['cours','formation_module.formation','formation_module.module'])
                    ->where('id',$fmcue->formation_module_cours_id)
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

        $pdf = PDF::loadView('pdf.noteEtudiantLmd', [
            'dataUes' => $dataUes,
            'decisionJury'=> $decisionJury,
            'typeNotes' => $typeNotes,
            'bulletin'=> $bulletin,
            'formation'=> Formation::find($formationId),
            'module'=> Module::find($moduleId),
            'etudiant'=> Etudiant::find($etudiantId),
            'appName'=>$appName = Customize::all()->last()
        ])->setPaper('A4', 'portrait'); // 'portrait' ou 'landscape' selon vos besoins
        // Retourner le PDF en réponse
        return $pdf->download('notes_etudiants.pdf');

        //$html = view('dashboard.noteEtudiantLmd.tableNoteEtudiant', compact('dataUes','decisionJury','typeNotes'))->render();
        //return Response::json(['html' => $html, 'success' => true,'retour'=>$dataUes ]);

    }

    public function listeNoteCoursPdf(Request $request)
    {
        $moduleIdInput = $request->input('module_idInput');
        $bulletinId = $request->input('bulletins_idInput');
        $filtre = $request->input('filtre');
        $TabtypeNotes = Note_Formule::all();
        $typeNotes = $TabtypeNotes->slice(0, $TabtypeNotes->count() - 1);
        // $typeNotes = $TabtypeNotes;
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

        // Génération du PDF
        $pdf = PDF::loadView('pdf.listeNoteCoursEtudiant', [
            'etudiantNotes' => $etudiantNotes,
            'typeNotes' => $typeNotes,
            'formation'=>  $formationModuleCoursPersonnel
        ])->setPaper('A4', 'portrait'); // 'portrait' ou 'landscape' selon vos besoins

        // Retourner le PDF en réponse
        return $pdf->download('notes_etudiants.pdf');

    }


}
