<?php

namespace App\Http\Controllers\dashboard;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Comptabilite;
use App\Models\FondDeCaisse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DetailsComptabiliter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class ComptabiliterController extends Controller
{
    public function getcomptabiliter($id)
    {
        $comptabiliters = Comptabilite::with(['reduction', 'souscription'])
            ->where('etudiants_id', $id)
            ->where('solder', 0)
            ->where('isdelete', false)
            ->get();
        $etudiant = Etudiant::find($id);
        $formations = Formation::where('isdelete', false) ->get();
        $html = view('dashboard.comptabiliter.comptabiliterList', compact('comptabiliters'))->render();
        return view('dashboard.comptabiliter.index', compact('comptabiliters', 'id', 'formations', 'html', 'etudiant'));
    }

    public function getcomptabiliterformation(Request $request)
    {
        $request->validate([
            'formation_id' => 'required',
            'etudiants_id' => 'required|exists:etudiants,id',
            'module_id' => 'nullable|exists:modules,id',
            'solder' => 'required',
        ]);
        if ($request->solder == 0) {
            $query = Comptabilite::with('souscription')
                ->where('etudiants_id', $request->get('etudiants_id'))
                ->where('solder', false)
                ->where('isdelete', false);
            if ($request->formation_id === 'tout') {
                $comptabiliters = $query->get();
            } else {
                $comptabiliters = $query->with('souscription.formation_module.formation')->get();;
            }
        } elseif ($request->solder == 1) {
            $query = Comptabilite::with('souscription')
                ->where('etudiants_id', $request->get('etudiants_id'))
                ->where('solder', true)
                ->where('isdelete', false);
            if ($request->formation_id === 'tout') {
                $comptabiliters = $query->get();
            } else {
                $comptabiliters = $query->with('souscription.formation_module.formation')->get();;
            }
        }

        $comptes = collect();
        foreach ($comptabiliters as $comptabiliter) {
            if ($request->formation_id === 'tout') {
                $comptes->push($comptabiliter);
            } elseif ($comptabiliter->souscription->formation_module->formation->id == $request->get('formation_id')) {
                if (isset($request->module_id)) {
                    if ($comptabiliter->souscription->formation_module->module->id == $request->get('module_id')) {
                        $comptes->push($comptabiliter);
                    }
                } else {
                    $comptes->push($comptabiliter);
                }
            }
        }
        $comptabiliters = $comptes;
        if ($request->solder == 0) {
            $html = view('dashboard.comptabiliter.comptabiliterFilteredList', compact('comptabiliters'))->render();
        } elseif ($request->solder == 1) {
            $html = view('dashboard.comptabiliter.comptabiliterSolderFilteredList', compact('comptabiliters'))->render();
        }
        return response()->json(['html' => $html, 'success' => true]);
    }

    public function saveComptabillite(Request $request)
    {
        $verification = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', auth()->user()->id )->first();
        if ($verification?->fermer_caisses)
        {
            notify()->error('cette journée a déja été cloturé', 'error');
            return redirect()->back();
        }

        $formationId = $request->input('formation_id');
        $moduleId = $request->input('modules_id');

        $comptabilite = Comptabilite::find($request->input('idcomptabiliter'));
        if ($comptabilite) {
            $solder = false;
            $montantTotale = $comptabilite->payer + intval($request->input('montant'));
            if ($montantTotale === $comptabilite->montant) {
                $solder = true;
            }

            $comptabilite->update(['payer' => $montantTotale, 'solder' => $solder]);

            DetailsComptabiliter::create([
                'comptabilite_id' => $comptabilite->id,
                'payer' => intval($request->input('montant')),
                'restante' => $comptabilite->montant - $montantTotale
            ]);

            notify()->success('Paiement éffectué avec  succes.', 'success');
            return redirect()
                ->route('get-comptabilite-etudiant', ['id' => $comptabilite->etudiants_id]);
        }
        notify()->error('Error: Comptabilite not found or unable to update.', 'Erreur');

        return redirect()->back();
    }

    public function solderComptabilite($id)
    {
        $solders = Comptabilite::with(['reduction', 'souscription'])
            ->where('etudiants_id', $id)
            ->where('solder', true)
            ->where('isdelete', false)
            ->get();

        $etudiant = Etudiant::find($id); // Récupération de l'étudiant

        $formations = Formation::where('isdelete', false)->get();

        return view('dashboard.comptabiliter.solder', compact('solders', 'id', 'formations', 'etudiant'));
    }

    public function annulerPaiement(Request $request)
    {

        $query = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
            ->with([
                'comptabilite',
                'comptabilite.etudiants',
                'comptabilite.souscription.formation_module.formation',
                'comptabilite.souscription.formation_module.module'
            ])
            ->where('isdelete', false)
            ->where('insert_by', auth()->user()->id);

        $details = [];
        $comptabilite = $query->get();
        $sommeTotale = 0;
        foreach ($comptabilite as $comp) {
            $details[] = [
                'id_detail' => $comp->id,
                'etudiant' => $comp->comptabilite->etudiants->nom . ' ' . $comp->comptabilite->etudiants->prenom,
                'scolarite' => $comp->comptabilite->montant,
                'somme_paye' => $comp->payer ?? 0,
                'somme_restante' => $comp->restante ?? 0,
                'formation' => $comp->comptabilite->souscription->formation_module->formation->nom,
                'module' => $comp->comptabilite->souscription->formation_module->module->nom,
                'id_comptabilite' => $comp->comptabilite->id,
                'created_at'=>$comp->comptabilite->created_at
            ];

            $sommeTotale = $comp->payer + $sommeTotale;
        }

        // Parcours des résultats pour construire le tableau $details
        if (isset($_POST['annuller'])) {

            $verification = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', auth()->user()->id )->first();
            if ($verification?->fermer_caisses)
            {
                notify()->error('cette journée a déja été cloturé', 'error');
                return redirect()->back();
            }
            $request->validate([
                'id_detailcomptabilite' => 'required|integer|exists:details_comptabiliters,id',
                'id_comptabilite' => 'required|integer|exists:comptabilites,id',
            ]);

            // Récupération des enregistrements avec findOrFail pour gérer les erreurs
            $detailcomptabilite = DetailsComptabiliter::findOrFail($request->id_detailcomptabilite);
            $comptabilite = Comptabilite::findOrFail($request->id_comptabilite);

            // Calcul du montant total après suppression
            $montantTotal = $comptabilite->payer - $detailcomptabilite->payer;

            // Déterminer si le paiement est soldé
            $solder = ($montantTotal >= $comptabilite->montant);

            // Mise à jour de l'enregistrement de Comptabilite
            $comptabilite->update([
                'payer' => $montantTotal,
                'solder' => $solder
            ]);

            // Suppression de l'enregistrement de DetailsComptabiliter
            //$detailcomptabilite->isdelete();
            $detailcomptabilite->isdelete = true;
            $detailcomptabilite->save();

            // Notification de succès
            notify()->success('Paiement annulé avec succès', 'Succès');

            // Redirection vers la page précédente avec un message de succès
            return redirect()->back();
        }
        return view('dashboard.comptabiliter.annulerPaiement', compact('details',));
    }

    public function show()
    {
        $details = $this->getComptabiliteDetails(10);

        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $details->setCollection($details->getCollection()->filter(function ($detail) use ($q) {
                return strpos(strtolower($detail['etudiant']), strtolower($q)) !== false;
            }));
        }

        if (isset($_GET['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('module.index');
        }

        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $details = $this->getComptabiliteDetails(0);
            $pdf = PDF::loadView('pdf.listeEtudiantComptabiliter', compact('details', 'q'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('listeDesscolarite.pdf');
        }

        $formations = Formation::where('isdelete', false) ->get();

        return view('dashboard.comptabiliter.show', compact('details', 'q', 'formations'));
    }


    public function filterdetail(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'nullable|exists:modules,id',
        ]);

        $etudiants = Etudiant::with([
            'souscription.formation_module.formation',
            'souscription.formation_module.module',
            'comptabilite.detailComptabilite'
        ]) ->where('isdelete', false)->get();

        $details = [];
        foreach ($etudiants as $etudiant) {
            $totalScolarite = 0;
            $totalPayer = 0;
            $totalRestant = 0;
            foreach ($etudiant->souscription as $souscription) {
                if ($souscription->formation_module->formation->id == $request['formation_id']) {
                    if ($request->module_id != '') {
                        if ($souscription->formation_module->module->id == $request['module_id']) {
                            // Trouver la dernière comptabilité pour chaque souscription
                            $lastComptabilite = $etudiant->comptabilite
                                ->where('souscriptions_id', $souscription->id)
                                ->where('isdelete', false)
                                ->sortByDesc('created_at')
                                ->last();

                            if ($lastComptabilite) {
                                $detailComptabilite = $lastComptabilite->detailComptabilite->first();

                                // Ajouter les montants pour cette souscription
                                $totalScolarite += $lastComptabilite->montant ?? 0;
                                $totalPayer += $lastComptabilite->payer ?? 0;
                                $totalRestant += $totalScolarite - $totalPayer ?? 0;
                            }
                        }
                    } else {
                        // Trouver la dernière comptabilité pour chaque souscription
                        $lastComptabilite = $etudiant->comptabilite
                            ->where('souscriptions_id', $souscription->id)
                            ->where('isdelete', false)
                            ->sortByDesc('created_at')
                            ->last();

                        if ($lastComptabilite) {
                            $detailComptabilite = $lastComptabilite->detailComptabilite->first();

                            // Ajouter les montants pour cette souscription
                            $totalScolarite += $lastComptabilite->montant ?? 0;
                            $totalPayer += $lastComptabilite->payer ?? 0;
                            $totalRestant += $totalScolarite - $totalPayer ?? 0;
                        };
                    }
                };
            };

            // Stocker les détails de l'étudiant
            $details[] = [
                'id' => $etudiant->id,
                'etudiant' => $etudiant->nom, // Assurez-vous que le modèle Etudiant a une propriété 'nom'
                'total_scolarite' => $totalScolarite,
                'total_payer' => $totalPayer,
                'total_restant' => $totalRestant,
            ];
        }
        $html = view('dashboard.comptabiliter.detailsList', compact('details'))->render();
        return response()->json(['html' => $html]);
    }

    public function getComptabiliteDetails($perPage = 10)
    {
        $etudiants = Etudiant::with([
            'souscription.formation_module.formation',
            'souscription.formation_module.module',
            'comptabilite.detailComptabilite'
        ])->where('isdelete', false)->get();

        $details = [];
        foreach ($etudiants as $etudiant) {
            $totalScolarite = 0;
            $totalPayer = 0;
            $totalRestant = 0;

            foreach ($etudiant->souscription as $souscription) {
                $formation = $souscription->formation_module->formation->nom ?? 'N/A';
                $module = $souscription->formation_module->module->nom ?? 'N/A';

                $lastComptabilite = $etudiant->comptabilite
                    ->where('souscriptions_id', $souscription->id)
                    ->sortByDesc('created_at')
                    ->where('isdelete', false)
                    ->first();

                if ($lastComptabilite) {
                    $detailComptabilite = $lastComptabilite->detailComptabilite->where('isdelete', false)->first();

                    $totalScolarite += $lastComptabilite->montant ?? 0;
                    $totalPayer += $lastComptabilite->payer ?? 0;
                    $totalRestant += $totalScolarite - $totalPayer ?? 0;
                }
            }

            $details[] = [
                'id' => $etudiant->id,
                'etudiant' => $etudiant->nom . ' ' . $etudiant->prenom,
                'total_scolarite' => $totalScolarite,
                'total_payer' => $totalPayer,
                'total_restant' => $totalRestant,
            ];
        }

        // Utilisation de request() à la place de Request::get()
        $page = request()->get('page', 1); // Page courante
        $offset = ($page * $perPage) - $perPage;

        if ($perPage !== 0) {
            $pagedDetails = array_slice($details, $offset, $perPage);
            return new LengthAwarePaginator($pagedDetails, count($details), $perPage, $page, [
                'path' => request()->url(),
                'query' => request()->query(),
            ]);
        }

        return $details;
    }

    public function currentDayComptabilite()
    {
        // Récupération des enregistrements comptables pour la date actuelle
        $query = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
            ->with([
                'comptabilite',
                'comptabilite.etudiants',
                'comptabilite.souscription.formation_module.formation',
                'comptabilite.souscription.formation_module.module'
            ])
            ->where('isdelete', false);

        $details = [];

        if (isset($_GET['filterd'])) {

            $personnel = $_GET['tab-personnel_id'] ?? null;

            if (!empty($personnel)) {
                $query->where('insert_by', $personnel);
            }
        }

        $user = auth()->user();
        if (!$user->can('filtre-par-personne-scolarite')) {
            $query->where('insert_by', auth()->user()->id);
        }

        $comptabilite = $query->get();

        $permissionName = 'gestion-scolarite';

        $users = User::join('role_user', 'users.id', '=', 'role_user.user_id')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->join('role_has_permissions', 'roles.id', '=', 'role_has_permissions.role_id')
            ->join('permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
            ->where('permissions.name', $permissionName)
            ->select('users.*')
            ->get();

        // Parcours des résultats pour construire le tableau $details
        $sommeTotale = 0;
        foreach ($comptabilite as $comp) {
            $details[] = [
                'id_detail' => $comp->id,
                'etudiant' => $comp->comptabilite->etudiants->nom . ' ' . $comp->comptabilite->etudiants->prenom,
                'scolarite' => $comp->comptabilite->montant,
                'somme_paye' => $comp->payer ?? 0,
                'somme_restante' => $comp->restante ?? 0,
                'formation' => $comp->comptabilite->souscription->formation_module->formation->nom,
                'module' => $comp->comptabilite->souscription->formation_module->module->nom,
                'id_comptabilite' => $comp->comptabilite->id
            ];

            $sommeTotale = $comp->payer + $sommeTotale;
        }

        // Affichage de la vue avec les détails comptables pour la date actuelle
        return view('dashboard.comptabiliter.currentdate', compact('details', 'users', 'sommeTotale'));
    }

    public function pdfCurentComptabilite()
    {

        $query = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
            ->with([
                'comptabilite',
                'comptabilite.etudiants',
                'comptabilite.souscription.formation_module.formation',
                'comptabilite.souscription.formation_module.module'
            ]);

        $details = [];
        $personnel = $_GET['tab-personnel_id_input'] ?? null;

        if (!empty($personnel)) {
            $query->where('insert_by', $personnel);
        }
        $user = auth()->user();
        if (!$user->can('filtre-par-personne-scolarite')) {
            $query->where('insert_by', auth()->user()->id);
        }

        $comptabilite = $query ->where('isdelete', false)->get();

        // Parcours des résultats pour construire le tableau $details
        $sommeTotale = 0;
        foreach ($comptabilite as $comp) {
            $details[] = [
                'id_detail' => $comp->id,
                'etudiant' => $comp->comptabilite->etudiants->nom . ' ' . $comp->comptabilite->etudiants->prenom,
                'scolarite' => $comp->comptabilite->montant,
                'somme_paye' => $comp->payer ?? 0,
                'somme_restante' => $comp->restante ?? 0,
                'formation' => $comp->comptabilite->souscription->formation_module->formation->nom,
                'module' => $comp->comptabilite->souscription->formation_module->module->nom,
                'id_comptabilite' => $comp->comptabilite->id
            ];

            $sommeTotale = $comp->payer + $sommeTotale;
        }

        $pdf = PDF::loadView('pdf.pointscolariteJournalier', compact('details', 'sommeTotale'));

        return $pdf->download('point_scolrite_journalier.pdf');

    }
    public function mescomptabiliter($id)
    {
        $comptabiliters = Comptabilite::with(['reduction', 'souscription'])
            ->where('etudiants_id', Auth::user()->etudiant_id)
            ->where('solder', 0)
            ->where('isdelete', false)
            ->get();

        $etudiant = Etudiant::find(Auth::user()->etudiant_id);
        $formations = Formation::where('isdelete', false) ->get();
        $html = view('dashboard.etudiant.comptabiliterListEtudiant', compact('comptabiliters'))->render();
        return view('dashboard.etudiant.MesComptabilites', compact('comptabiliters', 'id', 'formations', 'html', 'etudiant'));
    }

    public function mesComptabiliteSolder()
    {
        $solders = Comptabilite::with(['reduction', 'souscription'])
            ->where('etudiants_id', Auth::user()->etudiant_id)
            ->where('solder', true)
            ->where('isdelete', false)
            ->get();
        $etudiant = Etudiant::find(Auth::user()->etudiant_id); // Récupération de l'étudiant

        $formations = Formation::where('isdelete', false) ->get();
        return view('dashboard.etudiant.MesComptabilitesSolder', compact('solders', 'formations', 'etudiant'));
    }

}
