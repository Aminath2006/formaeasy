<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Comptabilite;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DetailsComptabiliter;
use Illuminate\Support\Facades\Auth;

class ComptabiliteController extends Controller
{
    public function show()
    {
        $details = $this->getComptabiliteDetails();
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            // Filtrer les étudiants dont le nom contient la chaîne de recherche
            $details = array_filter($details, function ($detail) use ($q) {
                return strpos(strtolower($detail['etudiant']), strtolower($q)) !== false;
            });
        }
        if (isset($_GEt['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('module.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            // Filtrer les étudiants dont le nom contient la chaîne de recherche
            $details = array_filter($details, function ($detail) use ($q) {
                return strpos(strtolower($detail['etudiant']), strtolower($q)) !== false;
            });
            //            $pdf = PDF::loadView('pdf.formationList', compact('formations', 'q'))
            //                ->setPaper('A4');
            //            return $pdf->download('ListeFormations.pdf');
        }
        $formations = Formation::all();
        return view('dashboard.comptabiliter.show', compact('details', 'q', 'formations'));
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

    public function getComptabiliteDetails()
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

            // Stocker les détails de l'étudiant
            $details[] = [
                'id' => $etudiant->id,
                'etudiant' => $etudiant->nom . ' ' . $etudiant->prenom, // Assurez-vous que le modèle Etudiant a une propriété 'nom'
                'total_scolarite' => $totalScolarite,
                'total_payer' => $totalPayer,
                'total_restant' => $totalRestant,
            ];
        }

        return $details;
    }
}
