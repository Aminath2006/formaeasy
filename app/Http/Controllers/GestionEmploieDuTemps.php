<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Formation;
use App\Models\Plannification;
use Illuminate\Http\Request;

class GestionEmploieDuTemps extends Controller
{
    public function addEmploieDuTemps()
    {
        $joursDeLaSemaine = [
            ["id" => 1, "nom" => "Lundi"],
            ["id" => 2, "nom" => "Mardi"],
            ["id" => 3, "nom" => "Mercredi"],
            ["id" => 4, "nom" => "Jeudi"],
            ["id" => 5, "nom" => "Vendredi"],
            ["id" => 6, "nom" => "Samedi"],
            ["id" => 7, "nom" => "Dimanche"]
        ];

        $formations = Formation::all();
        $periodes= Plannification::all();
        $salles = Classe::all();
        return view('dashboard.EmploieDuTemps.index', compact('joursDeLaSemaine','formations','periodes','salles'));
    }

    public function ajoutEmploieDutemps(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id',
            'periode_id' => 'required|exists:periodes,id',
            'date_debut' => 'required|date|before_or_equal:date_fin',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'nom' => 'required|string',
            'emploi_du_temps' => 'required|array',
            'emploi_du_temps.*.heure' => 'required|string',
            'emploi_du_temps.*.jour_id' => 'required|exists:jours,id',
            'emploi_du_temps.*.cours_id' => 'required|exists:cours,id',
            'emploi_du_temps.*.salle_id' => 'required|exists:salles,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        // Création de l'emploi du temps principal
        $emploiDuTemps = EmploiDuTemps::create([
            'formation_id' => $request->formation_id,
            'module_id' => $request->module_id,
            'periode_id' => $request->periode_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'nom' => $request->date_debut.'-'.$request->date_fin
        ]);

        // Récupération des détails et enregistrement dans la table détails
        foreach ($request->emploi_du_temps as $entry) {
            DetailsEmploiDuTemps::create([
                'emploi_du_temps_id' => $emploiDuTemps->id,
                'heure' => $entry['heure'],
                'jour_id' => $entry['jour_id'],
                'cours_id' => $entry['cours_id'],
                'salle_id' => $entry['salle_id']
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Emploi du temps ajouté avec succès.']);
    }
}
