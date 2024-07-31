<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Comptabilite;
use Illuminate\Http\Request;
use App\Models\DetailsComptabiliter;

class ComptabiliterController extends Controller
{
    public function getcomptabiliter($id)
    {
        $comptabiliters = Comptabilite::with('souscription')
            ->where('etudiants_id', $id)
            ->where('solder', false)
            ->get(); 
        
        return view('dashboard.comptabiliter.index', compact('comptabiliters', 'id'));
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

            return redirect()
                ->route('get-comptabilite-etudiant', ['id' => $comptabilite->etudiants_id])
                ->with('success', 'paiement éffectué avec  succes.');
        }

        return redirect()->back()->with('error', 'Error: Comptabilite not found or unable to update.');
    }

    public function solderComptabilite($id)
    {
        $solders = Comptabilite::with('souscription')
            ->where('etudiants_id', $id)
            ->where('solder', true)
            ->get();
        return view('dashboard.comptabiliter.solder',compact('solders', 'id'));
    }
}
