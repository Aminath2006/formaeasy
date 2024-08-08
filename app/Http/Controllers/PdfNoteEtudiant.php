<?php

namespace App\Http\Controllers;

use App\Models\Coefficient;
use App\Models\Etudiant;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\Note_Formule;
use App\Models\NoteEtudiant;
use App\Models\Rang;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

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
        $pdf = PDF::loadView('pdf.note_etudiant', [
            'etudiantNotes' => $etudiantNotes,
            'typeNotes' => $typeNotes,
        ])->setPaper('A4', 'landscape'); // 'portrait' ou 'landscape' selon vos besoins

        // Retourner le PDF en réponse
        return $pdf->download('notes_etudiants.pdf');
    }
}
