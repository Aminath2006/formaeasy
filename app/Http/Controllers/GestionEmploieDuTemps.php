<?php

namespace App\Http\Controllers;

use App\Models\Jours;
use App\Models\Salle;
use App\Models\Formation;
use App\Models\Souscription;
use Illuminate\Http\Request;
use App\Models\EmploiDuTemps;
use App\Models\Plannification;
use App\Models\FormationModule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\DetailsEmploiDuTemps;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\FormationModuleCoursPersonnel;

class GestionEmploieDuTemps extends Controller
{

    public function listeProgrammes()
    {
        $joursDeLaSemaine = Jours::all();
        $formation_modules = FormationModule::where('cloture', 0)->get();
        $periodes = Plannification::all();
        $emploisDuTemps = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])->get();
        return view('dashboard.EmploieDuTemps.liste', compact('emploisDuTemps', 'formation_modules', 'periodes', 'joursDeLaSemaine'));
    }

    public function voirPlus($id)
    {
        $emploiDuTemps = EmploiDuTemps::with('details')->findOrFail($id); // Supposant que vous avez une relation details dans votre modèle EmploiDuTemps

        return view('emploi-du-temps.pdf', compact('emploiDuTemps'));
    }

    public function generatePDF($id)
    {
        $emploiDuTemps = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])->findOrFail($id);
        $details = DetailsEmploiDuTemps::query()->with(['cours', 'salle'])->where('emploi_du_temps_id', $id)->get();
        $joursDeLaSemaine = Jours::all();

        $pdf = PDF::loadView('pdf.emploiedutemps', compact('emploiDuTemps', 'joursDeLaSemaine', 'details'))
            ->setPaper('A4', 'landscape');
        return $pdf->download('emploi-du-temps.pdf');
    }

    public function addEmploieDuTemps()
    {
        $joursDeLaSemaine = Jours::all();
        $formation_modules = FormationModule::where('cloture', 0)->get();
        // $periodes= Plannification::all();
        $salles = Salle::all();

        return view('dashboard.EmploieDuTemps.index', compact('joursDeLaSemaine', 'formation_modules', 'salles'));
    }

    public function ajoutEmploieDutemps(Request $request)
    {
        // Décoder les données JSON du champ caché

        $data = json_decode($request->tabData, true);

        // Validation des données
        $validator = Validator::make($data, [
            'module_id' => 'required|exists:formation_module,id',
            'periode_id' => 'required|exists:plannifications,id',
            'date_debut' => 'required|date|before_or_equal:date_fin',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }


        // Création de l'emploi du temps principal
        $emploiDuTemps = EmploiDuTemps::create([
            'formation_module_id' => $data['module_id'],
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
                    'heure' => 'nan',
                    'heure_debut' => $programme['heureDebut'],
                    'heure_fin' => $programme['heureFin'],
                ]);
            }
        }
        notify()->success('Emploie du temps ajoutée avec succès.', 'Succès');

        return  redirect()->route('liste-emploie-du-temps');
    }

    public function afficher($id)
    {
        $emploiDuTemps = EmploiDuTemps::with('details')->findOrFail($id);
        $joursDeLaSemaine = Jours::all();
        $formation_modules = FormationModule::where('cloture', 0)->get();
        $periodes = Plannification::where('formation_id', $emploiDuTemps->formation_module->formation->id)->get();
        $salles = Salle::all();

        // Pass necessary data to the view, e.g., formations, modules, jours, salles, etc.
        return view('dashboard.EmploieDuTemps.edit', compact(
            'emploiDuTemps',
            'joursDeLaSemaine',
            'formation_modules',
            'periodes',
            'salles'
        ));
    }

    public function miseAjour(Request $request, $id)
    {
        $request->validate([
            'tabData' => 'required|json',
        ]);

        $emploiDuTempsData = json_decode($request->tabData, true);

        DB::transaction(function () use ($emploiDuTempsData, $id) {
            $emploiDuTemps = EmploiDuTemps::findOrFail($id);
            $emploiDuTemps->update([
                'formation_module_id' => $emploiDuTempsData['module_id'],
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
                        'heure' => 'nan',
                    ]);
                }
            }
        });
        notify()->success('Emploi du temps mis à jour avec succès.', 'Succès');

        return redirect()->route('liste-emploie-du-temps');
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

    public function voirEmploieDuTemps(Request $request)
    {
        $joursDeLaSemaine = Jours::all();
        $periodes = Plannification::all();

        $donnees = Souscription::query()
            ->where('etudiants_id', Auth::user()->etudiant_id)
            ->with('formation_module.formation')
            ->with('formation_module.module')
            ->get();

        // Préparer les données pour la vue PDF
        $formation_modules = [];

        foreach ($donnees as $donne) {
            if ($donne->formation_module->formation->cloture === 0) {
                $formation_modules[] = [
                    'id' => $donne->formation_module->id,
                    'form_mod' => $donne->formation_module->formation->nom . ' | ' . $donne->formation_module->module->nom,
                ];
            }
        }
        $emploisDuTemps = [];
        foreach ($formation_modules as $item) {

            $emploi = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])
                ->where('formation_module_id', $item['id'])
                ->get();
            if (sizeof($emploi) > 0) {
                foreach ($emploi as $emp) {
                    $emploisDuTemps[] = $emp;
                }
            }
        }

        // dd($emploisDuTemps);

        return view('dashboard.EmploieDuTemps.voir_emplois_du_temps', compact('emploisDuTemps', 'formation_modules', 'periodes', 'joursDeLaSemaine'));
    }


    public function listeProgrammesEnseigant()
    {
        $id = Auth::user()->personnel_id;
        $joursDeLaSemaine = Jours::all();
        $periodes = Plannification::all();

        // Récupération des cours associés au personnel
        $fmces = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module',
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module'
        ])->where(['cloture' => false, 'personnels_id' => $id])->get();

        $formation_modules = [];
        foreach ($fmces as $donne) {
            $formation_module_id = $donne->formation_module_cours->formation_module->id;
            $formation_module_nom = $donne->formation_module_cours->formation_module->formation->nom . ' | ' . $donne->formation_module_cours->formation_module->module->nom;

            // Groupage par formation_module
            if (!isset($formation_modules[$formation_module_id])) {
                $formation_modules[$formation_module_id] = [
                    'id' => $formation_module_id,
                    'nom' => $formation_module_nom,
                ];
            }
        }

        // Charger les emplois du temps après avoir groupé les formation_modules
        $emploisDuTemps = [];
        foreach ($formation_modules as $item) {
            $emploi = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])
                ->where('formation_module_id', $item['id'])
                ->get();

            if (sizeof($emploi) > 0) {
                foreach ($emploi as $emp) {
                    $emploisDuTemps[] = $emp;
                }
            }
        }

        return view('dashboard.EmploieDuTemps.listeEmploieDuTempEnseignant', compact('formation_modules', 'emploisDuTemps', 'periodes', 'joursDeLaSemaine'));
    }

    public function voir($id)
    {
        $emploiDuTemps = EmploiDuTemps::with('details')->findOrFail($id);
        $joursDeLaSemaine = Jours::all();
        $formation_modules = FormationModule::find($emploiDuTemps->formation_module->formation->id);
        $periodes = Plannification::find($emploiDuTemps->plannification_id);
        $salles = Salle::all();

        // Pass necessary data to the view, e.g., formations, modules, jours, salles, etc.
        return view('dashboard.EmploieDuTemps.show', compact(
            'emploiDuTemps',
            'joursDeLaSemaine',
            'formation_modules',
            'periodes',
            'salles'
        ));
    }

    public function filterEmploisDuTemps(Request $request)
    {

        // dd($request->input('module_id'));

        $emploisDuTemps = [];

        if ($request->module_id === "0") {
            $donnees = Souscription::query()
                ->where('etudiants_id', Auth::user()->etudiant_id)
                ->with('formation_module.formation')
                ->with('formation_module.module')
                ->get();

            // Préparer les données pour la vue PDF
            $formation_modules = [];

            foreach ($donnees as $donne) {
                if ($donne->formation_module->formation->cloture === 0) {
                    $formation_modules[] = [
                        'id' => $donne->formation_module->id,
                        'form_mod' => $donne->formation_module->formation->nom . ' | ' . $donne->formation_module->module->nom,
                    ];
                }
            }
            foreach ($formation_modules as $item) {

                $emploi = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])
                    ->where('formation_module_id', $item['id'])
                    ->get();
                if (sizeof($emploi) > 0) {
                    foreach ($emploi as $emp) {
                        $emploisDuTemps[] = $emp;
                    }
                }
            }
        } else {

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
        }

        $html = view('dashboard.EmploieDuTemps.tableBody', compact('emploisDuTemps'))->render();
        return Response::json(['html' => $html, 'success' => true, 'data' => $request->input('formation_id')]);
    }

    public function filterEmploisDuTemps_personnel(Request $request)
<<<<<<< HEAD
    {
=======
    { 
>>>>>>> 2e24de6ba65c2f04f89c06d92437969d144058bf
        $emploisDuTemps = [];

        if ($request->input('module_id') == '0') {
            $fmces = FormationModuleCoursPersonnel::with([
                'formation_module_cours.formation_module',
                'formation_module_cours.formation_module.formation',
                'formation_module_cours.formation_module.module'
            ])->where(['cloture' => false, 'personnels_id' => Auth::user()->personnel_id])->get();
            // dd($fmces);
            $formation_modules = [];
            foreach ($fmces as $donne) {
                $formation_modules[] = [
                    'id' => $donne->formation_module_cours->id,
                    'nom' => $donne->formation_module_cours->formation_module->formation->nom . ' | ' . $donne->formation_module_cours->formation_module->module->nom,
                ];
            }

            $emploisDuTemps = [];
            foreach ($formation_modules as $item) {

                $emploi = EmploiDuTemps::with(['formation_module.formation', 'formation_module.module', 'periode'])
                    ->where('formation_module_id', $item['id'])
                    ->get();
                if (sizeof($emploi) > 0) {
                    foreach ($emploi as $emp) {
                        $emploisDuTemps[] = $emp;
                    }
                }
            }
        } else {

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
        }

        $html = view('dashboard.EmploieDuTemps.tableBody', compact('emploisDuTemps'))->render();
        return Response::json(['html' => $html, 'success' => true, 'data' => $request->input('formation_id')]);
    }
}
