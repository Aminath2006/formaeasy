<?php

namespace App\Http\Controllers;

use App\Models\Comptabilite;
use App\Models\DetailsComptabiliter;
use App\Models\Formation;
use Illuminate\Http\Request;

class ComptabiliterController extends Controller
{
    public function getcomptabiliter($id)
    {
        $comptabiliters = Comptabilite::with('souscription')
            ->where('etudiants_id', $id)
            ->where('solder', false)
            ->get();
        $formations = Formation::all();
        $html = view('dashboard.comptabiliter.comptabiliterList', compact('comptabiliters'))->render();
        return view('dashboard.comptabiliter.index', compact('comptabiliters', 'id', 'formations', 'html'));
    }

    public function getcomptabiliterformation(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'etudiants_id' => 'required|exists:etudiants,id',
            'module_id' => 'nullable|exists:modules,id',
            'solder' => 'required',
        ]);
        if ($request->solder == 0) {
            $comptabiliters = Comptabilite::with('souscription')
                ->where('etudiants_id', $request->get('etudiants_id'))
                ->where('solder', false)
                ->with('souscription.formation_module.formation')
                ->get();
        } elseif ($request->solder == 1) {
            $comptabiliters = Comptabilite::with('souscription')
                ->where('etudiants_id', $request->get('etudiants_id'))
                ->where('solder', true)
                ->with('souscription.formation_module.formation')
                ->get();
        }

        $comptes = collect();
        foreach ($comptabiliters as $comptabiliter) {
            if ($comptabiliter->souscription->formation_module->formation->id == $request->get('formation_id')) {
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
        $html = view('dashboard.comptabiliter.comptabiliterFilteredList', compact('comptabiliters'))->render();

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

            notify()->error('paiement éffectué avec  succes.' , 'error');
            return redirect()
                ->route('get-comptabilite-etudiant', ['id' => $comptabilite->etudiants_id]);
        }
        notify()->error('Error: Comptabilite not found or unable to update.', 'erreur');

        return redirect()->back();
    }

    public function solderComptabilite($id)
    {
        $solders = Comptabilite::with('souscription')
            ->where('etudiants_id', $id)
            ->where('solder', true)
            ->get();
        $formations = Formation::all();

        return view('dashboard.comptabiliter.solder', compact('solders', 'id', 'formations'));
    }
}
