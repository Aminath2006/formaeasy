<?php

namespace App\Http\Controllers;

use App\Models\Comptabilite;
use App\Models\Cours;
use App\Models\DetailsComptabiliter;
use App\Models\EmploiDuTemps;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\PayerParTranche;
use App\Models\Plannification;
use App\Models\Souscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;


class AjaxController extends Controller
{
    public function listeModule(Request $request)
    {
        $validateData = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'etudiants_id' => 'required|exists:etudiants,id',
        ]);
        $formationId = $request->input('formation_id');
        $etudiantId = $request->input('etudiants_id');

        $formation = Formation::findOrFail($formationId);
        $modules = $formation->modules;
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiantId)
            ->with('formation_module.module')
            ->with('formation_module.formation')
            ->get();
        foreach ($donnees as $donnee) {
            if ($donnee->formation_module->formation->id != $formationId) {
                $donnees->except($donnee->id);
            }
        }
        foreach ($modules as $module) {
            $module->existe = false;

            foreach ($donnees as $donne) {
                if ($donne->formation_module->modules_id == $module->id) {
                    $module->existe = true;
                    break;
                }
            }
        }


        $html = view('dashboard.etudiant.listeModule', compact('modules'))->render();
        return Response::json(['html' => $html, 'success' => true, 'modules' => $modules, 'data' => $donnees]);
    }

    public function addEtudiantModule(Request $request)
    {
        $aujourdHui = Carbon::now();
        $aujourdHuiFormate = $aujourdHui->format('Y-m-d H:i:s');

        $etudiantId = $request->etudiant_id;
        $tabformation = json_decode($request->tabformation, true);
        $message = 'module ajouté avec succès';

        foreach ($tabformation as $item) {
            $formationId = null;
            $moduleId = null;
            $modulePrice = null;

            // Check if the module object has a 'formation_module' property
            if (isset($item['formation_module'])) {
                $formationId = $item['formation_module']['formation']['id'];
                $moduleId = $item['formation_module']['module']['id'];
                $modulePrice = $item['formation_module']['module']['prix'];
            } else {
                // Otherwise, assume it has 'formation' and 'modules' properties directly
                $formationId = $item['formation']['id'];
                $moduleId = $item['modules']['id'];
                $modulePrice = $item['modules']['prix'];
            }

            // Vérifier si la souscription existe déjà
            $formaton_module = FormationModule::where('formation_id', $formationId)
                ->where('module_id', $moduleId)
                ->first();
            $souscriptionExistante = Souscription::where('etudiants_id', $etudiantId)
                ->where('formation_module_id', $formaton_module->id)
                ->where('etat', true)
                ->first();

            if (!$souscriptionExistante) {
                // Créer la souscription si elle n'existe pas
                $souscription = Souscription::create([
                    'etudiants_id' => $etudiantId,
                    'formation_module_id' => $formaton_module->id,
                    'etat' => true,
                ]);

                // Maintenant, créer la comptabilité associée à cette souscription
                Comptabilite::create([
                    'etudiants_id' => $etudiantId,
                    'montant' => $modulePrice,
                    'solder' => false,
                    'date_paiement' => $aujourdHuiFormate,
                    'souscriptions_id' => $souscription->id,
                    'payer' => 0,
                ]);
            }
        }
        notify()->success('formation ajoutées avec succès.', 'Succès');

        return redirect()->back();
    }

    public function getEtudiantModule($id)
    {
        $donnees = Souscription::query()
            ->where('etudiants_id', $id)
            ->orderByDesc('id')
            ->get();

        //        $donneesRegroupes=[];
        //
        //        foreach ($donnees as $donnee) {
        //            $formationId = $donnee['formation_id'];
        //            if (!isset($donneesRegroupes[$formationId])) {
        //                $donneesRegroupes[$formationId] = [];
        //            }
        //            $donneesRegroupes[$formationId][] = $donnee;
        //        }

        $html = view('dashboard.etudiant.listeModuleEtudiant', compact('donnees'))->render();
        return Response::json(['html' => $html, 'success' => true, 'data' => $donnees]);
    }

    public function AjaxgetModuleFormation(Request $request)
    {
        $validateData = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'modules_id' => 'required|exists:modules,id',

        ]);
        $formationId = $request->input('formation_id');
        $moduleId = $request->input('modules_id');

        $formation = Formation::find($formationId);
        $module = $formation->modules->firstWhere('id', $moduleId);
        $data = ['formation' => $formation, 'modules' => $module];

        return Response::json(['success' => true, 'data' => $data, 'formation' => $formation]);
    }

    public function getConptabiliter($id)
    {
        $comptabilite = Comptabilite::find($id)->with('souscription.formation_module.module')->first();
        $idmodule = $comptabilite->souscription->formation_module->module->id;
        $payerParTranche = PayerParTranche::query()->where('modules_id', $idmodule)->get();
        $payerParTrancheExiste = false;
        if (sizeof($payerParTranche) > 0) {
            $payerParTrancheExiste = true;
        }

        $html = view('dashboard.comptabiliter.donneeFacture', compact('comptabilite', 'payerParTranche', 'payerParTrancheExiste'))->render();

        return Response::json(['html' => $html, 'success' => true, 'formation' => $comptabilite->souscription->formation_module->formation->nom . ' module : ' . $comptabilite->souscription->formation_module->module->nom]);
    }

    public function getDetailsComptabiliter($id)
    {
        $detailsComptabiliter = DetailsComptabiliter::query()->where('comptabilite_id', $id)->get();
        $comptabilite = Comptabilite::find($id);
        $html = view('dashboard.comptabiliter.detailsFacture', compact('detailsComptabiliter'))->render();

        return Response::json(['html' => $html, 'success' => true, 'formation' => $comptabilite->souscription->formation_module->formation->nom . ' module : ' . $comptabilite->souscription->formation_module->module->nom]);
    }

    public function genererPdf()
    {

        $data = [
            'title' => 'Document PDF généré avec Laravel & DomPDF',
            'content' => 'Contenu du document PDF',
        ];

        // Génération du PDF avec DomPDF
        $pdf = PDF::loadView('pdf.document', $data);

        // Optionnel : Téléchargement du PDF
        return $pdf->download('document.pdf');
    }

    public function getformationModule($id)
    {
        $module = Formation::find($id)->modules;
        return Response::json(['module' => $module, 'success' => true]);
    }

    public function coursFormationModule(Request $request)
    {

        $validation = $this->validate($request, [
            'moduleId' => 'required|exists:modules,id',
            'formationId' => 'required|exists:formations,id',
        ]);

        $formationId = $request->input('formationId');
        $moduleId = $request->input('moduleId');

        $data = FormationModuleCours::query()
            ->where('formation_id', $formationId)
            ->where('module_id', $moduleId)
            ->with('formation', 'module') // Charger les relations formation et module
            ->get();

        $cours = [];
        foreach ($data as $donne) {
            $cours[] = Cours::find($donne->cours_id);
        }

        return Response::json(['cours' => $cours, 'success' => true]);
    }

    public function getPeriode($id)
    {
        $periode = Plannification::find($id);
        return Response::json(['periode' => $periode, 'success' => true]);
    }

    public function filterEmploisDuTemps(Request $request)
    {

        $query = EmploiDuTemps::query();

        if ($request->input('formation_id') !== null) {
            $query->where('formation_id', $request->input('formation_id'));
        }

        if ($request->input('module_id') !== null) {
            $query->where('module_id', $request->input('module_id'));
        }

        if ($request->input('periode_id') !== null) {
            $query->where('plannification_id', $request->input('periode_id'));
        }

        if ($request->input('date_debut')) {
            $query->where('date_debut', '>=', $request->input('date_debut'));
        }

        if ($request->input('date_fin') !== null) {
            $query->where('date_fin', '<=', $request->input('date_fin'));
        }

        $emploisDuTemps = $query->with(['formations', 'modules', 'periode'])->get();


        $html = view('dashboard.EmploieDuTemps.tableBody', compact('emploisDuTemps'))->render();
        return Response::json(['html' => $html, 'success' => true, 'data' => $request->input('formation_id')]);
    }

    public function checkEmploiDuTemps(Request $request)
    {
        $formationId = $request->input('formation_id');
        $moduleId = $request->input('module_id');
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');

        // Récupérer les emplois du temps pour le module de la formation choisie
        $emploisDuTemps = EmploiDuTemps::where('formation_id', $formationId)
            ->where('module_id', $moduleId)
            ->where(function ($query) use ($dateDebut, $dateFin) {
                // Vérifier les conflits de dates
                $query->where(function ($query) use ($dateDebut, $dateFin) {
                    $query->where('date_debut', '<=', $dateDebut)
                        ->where('date_fin', '>=', $dateDebut);
                })->orWhere(function ($query) use ($dateDebut, $dateFin) {
                    $query->where('date_debut', '<=', $dateFin)
                        ->where('date_fin', '>=', $dateFin);
                })->orWhere(function ($query) use ($dateDebut, $dateFin) {
                    $query->where('date_debut', '>=', $dateDebut)
                        ->where('date_fin', '<=', $dateFin);
                });
            })->get();

        return response()->json(['emplois_du_temps' => $emploisDuTemps]);
    }
}
