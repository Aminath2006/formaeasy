<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Comptabilite;
use App\Models\Etudiant;

class ComptabiliteController extends Controller
{
    public function show()
    {
        $details = $this->getComptabiliteDetails();
        return view('dashboard.comptabiliter.show', compact('details'));
    }

    public function currentDayComptabilite()
    {
        $comptabilite = comptabilite::where('date_paiement', date('Y-m-d'))
                                      ->with('etudiants')
                                      ->with('detailComptabilite')

            ->with('souscription.formation')->with('souscription.module')->get()   ;

        $details =[] ;
        foreach ($comptabilite as $comp) {
            $details[] = [
                'id' => $comp->etudiants->id,
                'etudiant' => $comp->etudiants->nom,
                'scolarité' => $comp->montant,
                'somme payé' => $comp->detailComptabilite->first()->payer,
                'somme restante' => $comp->detailComptabilite->first()->restante,
                'formation' => $comp->souscription->formation->nom,
                'module' => $comp->souscription->module->nom,
            ];


        }
        return view('dashboard.comptabiliter.currentdate', compact('details'));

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
                $formation = $souscription->formation->nom ?? 'N/A';
                $module = $souscription->module->nom ?? 'N/A';

                // Trouver la dernière comptabilité pour chaque souscription
                $lastComptabilite = $etudiant->comptabilite
                    ->where('souscriptions_id', $souscription->id)
                    ->sortByDesc('created_at')
                    ->first();

                if ($lastComptabilite) {
                    $detailComptabilite = $lastComptabilite->detailComptabilite->first();

                    // Ajouter les montants pour cette souscription
                    $totalScolarite += $lastComptabilite->montant ?? 0;
                    $totalPayer += $lastComptabilite->payer ?? 0;
                    $totalRestant += $detailComptabilite->restante ?? 0;
                }
            }

            // Stocker les détails de l'étudiant
            $details[] = [
                'id' => $etudiant->id,
                'etudiant' => $etudiant->nom, // Assurez-vous que le modèle Etudiant a une propriété 'nom'
                'total_scolarite' => $totalScolarite,
                'total_payer' => $totalPayer,
                'total_restant' => $totalRestant,
            ];
        }

        return $details;
    }
}
