<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Comptabilite;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\DetailsComptabiliter;
use Illuminate\Pagination\LengthAwarePaginator;

class ComptabiliterController extends Controller
{
    public function getcomptabiliter($id)
    {
        $comptabiliters = Comptabilite::with(['reduction','souscription'])
            ->where('etudiants_id', $id)
            ->where('solder', 0)
            ->get();
        $etudiant = Etudiant::find($id);
        $formations = Formation::all();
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
                ->where('solder', false);
            if ($request->formation_id === 'tout') {
                $comptabiliters = $query->get();
            } else {
                $comptabiliters = $query->with('souscription.formation_module.formation')->get();;
            }
        } elseif ($request->solder == 1) {
            $query = Comptabilite::with('souscription')
                ->where('etudiants_id', $request->get('etudiants_id'))
                ->where('solder', true);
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
        $solders = Comptabilite::with(['reduction','souscription'])
            ->where('etudiants_id', $id)
            ->where('solder', true)
            ->get();

        $etudiant = Etudiant::find($id); // Récupération de l'étudiant

        $formations = Formation::all();

        return view('dashboard.comptabiliter.solder', compact('solders', 'id', 'formations', 'etudiant'));
    }

    public function annulerPaiement(Request $request)
    {
        // Validation des données de la requête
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
        $detailcomptabilite->delete();

        // Notification de succès
        notify('Paiement annulé avec succès', 'Succès');

        // Redirection vers la page précédente avec un message de succès
        return redirect()->back();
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

        $formations = Formation::all();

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
        ])->get();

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
        ])->get();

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
                    ->first();

                if ($lastComptabilite) {
                    $detailComptabilite = $lastComptabilite->detailComptabilite->first();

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
        $comptabilite = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
            ->with([
                'comptabilite',
                'comptabilite.etudiants',
                'comptabilite.souscription.formation_module.formation',
                'comptabilite.souscription.formation_module.module'
            ])
            ->get();

        $details = [];

        // Parcours des résultats pour construire le tableau $details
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

        }

        // Affichage de la vue avec les détails comptables pour la date actuelle
        return view('dashboard.comptabiliter.currentdate', compact('details'));
    }
}
