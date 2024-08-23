<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Comptabilite;
use Illuminate\Http\Request;
use App\Models\DetailsComptabiliter;

class ComptabiliterController extends Controller
{
    public function getcomptabiliter($id)
    {
        $comptabiliters = Comptabilite::with('souscription')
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
        $solders = Comptabilite::with('souscription')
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
}
