<?php

namespace App\Http\Controllers;

use App\Models\Jours;
use App\Models\Salle;
use App\Models\Formation;
use Illuminate\Http\Request;
use App\Models\EmploiDuTemps;
use App\Models\Plannification;
use App\Models\FormationModule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\DetailsEmploiDuTemps;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class GestionEmploieDuTemps extends Controller
{

    public function listeProgrammes()
    {
        $joursDeLaSemaine = Jours::all();
        $formations = Formation::all();
        $periodes= Plannification::all();
        $data = EmploiDuTemps::all();
        return view('dashboard.EmploieDuTemps.liste', compact('data', 'formations', 'periodes', 'joursDeLaSemaine'));
    }

    public function voirPlus($id)
    {
        $emploiDuTemps = EmploiDuTemps::with('details')->findOrFail($id); // Supposant que vous avez une relation `details` dans votre modèle EmploiDuTemps

        return view('emploi-du-temps.pdf', compact('emploiDuTemps'));
    }

    public function generatePDF($id)
    {
        $emploiDuTemps = EmploiDuTemps::with('details')->findOrFail($id);
        $details = DetailsEmploiDuTemps::query()->with(['cours','salle'])->where('emploi_du_temps_id',$id)->get();
        $joursDeLaSemaine = Jours::all();

        $pdf = PDF::loadView('pdf.emploiedutemps', compact('emploiDuTemps','joursDeLaSemaine','details'))
            ->setPaper('A4', 'landscape');
        return $pdf->download('emploi-du-temps.pdf');
    }

    public function addEmploieDuTemps()
    {
        $joursDeLaSemaine = Jours::all();
        $formations = Formation::all();
        $periodes= Plannification::all();
        $salles = Salle::all();
        return view('dashboard.EmploieDuTemps.index', compact('joursDeLaSemaine','formations','periodes','salles'));
    }

    public function ajoutEmploieDutemps(Request $request)
    {
        // Décoder les données JSON du champ caché

        $data = json_decode($request->tabData, true);

        // Validation des données
        $validator = Validator::make($data, [
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id',
            'periode_id' => 'required|exists:plannifications,id',
            'date_debut' => 'required|date|before_or_equal:date_fin',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        // Création de l'emploi du temps principal
        $emploiDuTemps = EmploiDuTemps::create([
            'formation_id' => $data['formation_id'],
            'module_id' => $data['module_id'],
            'plannification_id' => $data['periode_id'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
            'nom' => $data['date_debut'] . '-' . $data['date_fin']
        ]);

        // Récupération des détails et enregistrement dans la table détails
        foreach ($data['emploi_du_temps'] as $jour) {
            foreach ($jour['programe'] as $programme) {
                DetailsEmploiDuTemps::create([
                    'emploi_du_temps_id' => $emploiDuTemps->id,
                    'jours_id' => $jour['jour'],
                    'cours_id' => $programme['cours'],
                    'salle_id' => $programme['salle'],
                    'heure'=>'nan',
                    'heure_debut' => $programme['heureDebut'],
                    'heure_fin' => $programme['heureFin'],
                ]);
            }
        }
        notify()->success('Emploie du temps ajoutée avec succès.', 'Succès');

        return  redirect()->route('liste-emploie-du-temps');
    }

    public function edit($id)
    {
        $emploiDuTemps = EmploiDuTemps::with('details')->findOrFail($id);
        // Pass necessary data to the view, e.g., formations, modules, jours, salles, etc.
        return view('emplois_du_temps.edit', compact('emploiDuTemps'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tabData' => 'required|json',
        ]);

        $emploiDuTempsData = json_decode($request->tabData, true);

        DB::transaction(function () use ($emploiDuTempsData, $id) {
            $emploiDuTemps = EmploiDuTemps::findOrFail($id);
            $emploiDuTemps->update([
                'formation_id' => $emploiDuTempsData['formation_id'],
                'module_id' => $emploiDuTempsData['module_id'],
                'plannification_id' => $emploiDuTempsData['periode_id'],
                'date_debut' => $emploiDuTempsData['date_debut'],
                'date_fin' => $emploiDuTempsData['date_fin'],
                'nom' => $emploiDuTempsData['date_debut'] . '-' . $emploiDuTempsData['date_fin']
            ]);

            DetailsEmploiDuTemps::where('emploi_du_temps_id', $id)->delete();

            foreach ($emploiDuTempsData['emploi_du_temps'] as $jour) {
                foreach ($jour['programe'] as $programme) {
                    DetailsEmploiDuTemps::create([
                        'emploi_du_temps_id' => $emploiDuTemps->id,
                        'jours_id' => $jour['jour'],
                        'cours_id' => $programme['cours'],
                        'salle_id' => $programme['salle'],
                        'heure_debut' => $programme['heureDebut'],
                        'heure_fin' => $programme['heureFin'],
                    ]);
                }
            }
        });
        notify()->success('Emploi du temps mis à jour avec succès.', 'Succès');

        return redirect()->route('emplois_du_temps.index');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $emploiDuTemps = EmploiDuTemps::findOrFail($id);
            DetailsEmploiDuTemps::where('emploi_du_temps_id', $id)->delete();
            $emploiDuTemps->delete();
        });
        notify()->success('Emploi du temps supprimé avec succès.', 'Succès');

        return redirect()->route('emplois_du_temps.index');
    }

    public function voirEmploieDuTemps(Request $request) {
        $data = $request->validate([

        ]);
        $user = Auth::user()->id;
        
        $joursDeLaSemaine = Jours::all();
        $formation_modules = FormationModule::where('cloture', 0)->get();
        $periodes= Plannification::all();
        $emploisDuTemps = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])->get();
        return view('dashboard.EmploieDuTemps.voir_emplois_du_temps');
    }
}
