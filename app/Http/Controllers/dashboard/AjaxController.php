<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Comptabilite;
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
                if ($donne->formation_module->module->id == $module->id) {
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
            $formationId = $item['formation_module']['formation']['id'];
            $moduleId = $item['formation_module']['module']['id'];
            $modulePrice = $item['montant'];
            $montantApayer = $item['montantApayer'];
            $reductionId = null;

            // Check if the module object has a 'formation_module' property
            if (isset($item['reduction'])) {
                $reductionId = $item['reduction']['id'];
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
                    'montant' => $montantApayer,
                    'solder' => false,
                    'reduction_id'=>$reductionId,
                    'date_paiement' => $aujourdHuiFormate,
                    'souscriptions_id' => $souscription->id,
                    'payer' => 0,
                ]);
            }
        }
        notify()->success('Module ajoutées avec succès a l\'etudiant.', 'Succès');

        return redirect()->back();
    }
        public function getEtudiantModule($id)
    {
        $donnees = Souscription::query()
            ->where('etudiants_id', $id)
            ->whereHas('formation_module', function($query) {
                $query->where('cloture', false);
            })
            ->with('comptabilite')
            ->with('comptabilite.reduction')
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
        $comptabilite = Comptabilite::where('id', $id)->with('souscription.formation_module.module')->first();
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
        $detailsComptabiliter = DetailsComptabiliter::query()->where('comptabilite_id', $id)->where('isdelete', false)->get();
        $comptabilite = Comptabilite::where('id', $id)->with('souscription.formation_module.module')->first();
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
        ]);

        $moduleId = $request->input('moduleId');

        $data = FormationModuleCours::query()
            ->where('formation_module_id', $moduleId)
            ->with(['formation_module.formation', 'cours', 'formation_module.module']) // Charger les relations formation et module
            ->get();

        $periode = Plannification::where('formation_id', $data[0]->formation_module->formation->id)->where('isdelete', false)->get();
        return Response::json(['cours' => $data, 'periode' => $periode, 'success' => true]);
    }

    public function getPeriode($id)
    {
        $periode = Plannification::find($id);
        return Response::json(['periode' => $periode, 'success' => true]);
    }

    public function filterEmploisDuTemps(Request $request)
    {

        $query = EmploiDuTemps::query();

        if ($request->input('module_id') !== null) {
            $query->where('formation_module_id', $request->input('module_id'));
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

        $emploisDuTemps = $query->with(['formation_module.formation', 'formation_module.module', 'periode'])->get();


        $html = view('dashboard.EmploieDuTemps.tableBody', compact('emploisDuTemps'))->render();
        return Response::json(['html' => $html, 'success' => true, 'data' => $request->input('formation_id')]);
    }

    public function checkEmploiDuTemps(Request $request)
    {
       // $formationId = $request->input('formation_id');
        // $moduleId = $request->input('module_id');
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');
        $emploisDuTemps = null;
        $existe = false;
        $idEmploie = $request->input('id_emploieDuTemps');
        $mf = FormationModule::find( $moduleId = $request->input('module_id'));
        if ($mf)
        {
            $emploisDuTemps = EmploiDuTemps::where('formation_module_id',$mf->id)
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
                })->first();
        }
        if ($emploisDuTemps) {
            $existe = true;
            if ($idEmploie && $emploisDuTemps->id == $idEmploie  )
            {
                $existe = false;
            }
        }

        return response()->json(['result' => $existe]);
    }
}
