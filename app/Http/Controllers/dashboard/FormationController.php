<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class FormationController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formations = Formation::with('modules');
        $modules = Module::all();
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $formations = $formations->where('nom', 'LIKE', '%' . $q . '%');
        }
        if (isset($_GEt['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('module.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $formations = Formation::where('nom', 'LIKE', '%' . $q . '%')->where('isdelete', false)->get();
            $pdf = PDF::loadView('pdf.formationList', compact('formations', 'q'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('ListeFormations.pdf');
        }

        $formations = $formations->where('isdelete', false)->paginate(10);
        return view('dashboard.formation.index', compact('formations', 'modules', 'q'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',

            'date_debut.required' => 'La date de début est obligatoire.',
            'date_debut.date' => 'La date de début doit être une date valide.',

            'date_fin.required' => 'La date de fin est obligatoire.',
            'date_fin.date' => 'La date de fin doit être une date valide.',
            'date_fin.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ]);

        $existe = Formation::where('nom',$validatedData['nom'])->where('isdelete', false)->first();

        if ($existe) {
            notify()->error('une formation possede déja se nom');
            return redirect()->back();
        }

        $formation = Formation::create([
            'nom' => $validatedData['nom'],
            'Description' => $validatedData['description'],
            'date_debut' => $validatedData['date_debut'],
            'date_fin' => $validatedData['date_fin'],
        ]);
        $formation->modules()->attach($request->input('modules'));

        notify()->success('Formation ajoutée avec succès.', 'Succès');

        return redirect()->route('formations.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Formation $formation)
    {
        $modules = Module::where('isdelete', false)->get();
        $formation->load('modules');
        $formationRessources = Formation::with('ressources')->findOrFail($formation->id);
        foreach ($modules as $module) {
            $module->existe = $formation->modules->contains('id', $module->id);
        }
        $listemodulesFormation = $formation->modules;
        session()->flash('notify_success', ['message' => 'Opération réussie', 'title' => 'Succès']);
        return view('dashboard.formation.show', compact('formation', 'modules', 'listemodulesFormation', 'formationRessources'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Formation $formation)
    {
        if ($formation->cloture == true) {
            notify()->error('Cette Formation Est Déjà cloturé');
            return redirect()->back();
        }
        $formations = Formation::with('modules');
        $modules = Module::all();
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $formations = $formations->where('nom', 'LIKE', '%' . $q . '%');
        }
        if (isset($_GEt['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('module.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $formations = Formation::where('nom', 'LIKE', '%' . $q . '%')->where('isdelete', false)->get();
            $pdf = PDF::loadView('pdf.formationList', compact('formations', 'q'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('ListeFormations.pdf');
        }

        $formations = $formations->where('isdelete', false)->paginate(10);
        return view('dashboard.formation.edit', compact('formation', 'formations', 'modules', 'q'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formation $formation)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',

            'date_debut.required' => 'La date de début est obligatoire.',
            'date_debut.date' => 'La date de début doit être une date valide.',

            'date_fin.required' => 'La date de fin est obligatoire.',
            'date_fin.date' => 'La date de fin doit être une date valide.',
            'date_fin.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ]);

        if ($formation->cloture == true) {
            notify()->error('Cette Formation Est Déjà cloturé');
            return redirect()->back();
        }

        $existe = Formation::where('nom',$validatedData['nom'])->where('isdelete', false)->first();

        if ($existe && $existe->id !== $formation->id  ) {
            notify()->error('une formation possede déja se nom');
            return redirect()->back();
        }


        $formation->update([
            'nom' => $validatedData['nom'],
            'Description' => $validatedData['description'],
            'date_debut' => $validatedData['date_debut'],
            'date_fin' => $validatedData['date_fin'],
        ]);
        $formation->modules()->sync($request->input('modules'));
        notify()->success('Formation mise à jour avec succès', 'Succès');

        return redirect()->route('formations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $formation = Formation::findOrFail($id);
        if ($formation->cloture == true) {
            notify()->error('Cette Formation Est Déjà cloturé');
            return redirect()->back();
        }
        $formation_module = FormationModule::where('formation_id', $formation->id)->first();
        if (!$formation_module) {
            $formation->isdelete = true;
            $formation->save();
            notify()->success('Formation Supprimer avec succès', 'Succès');
            return redirect()->route('formations.index');
        }

        notify()->error('Cette formation contient déja des modules', 'Erreur');

        return redirect()->route('formations.index');
    }

    public function handleCloture(Formation $formation)
    {
        $state = '';
        if ($formation->cloture == 1) {
            $formation->cloture = 0;
            $formation->save();
            $state = 'Ouverte';
            $formation_actuelle = $formation;
            $formation = Formation::with(['formation_module.formationModuleCours.formation_module_cours_UE', 'formation_module.formationModuleCours.formation_module_cours_personnel'])->findOrFail($formation_actuelle->id);
            if (isset($formation->formation_module)) {
                foreach ($formation->formation_module as $formation_module) {
                    $formation_module->cloture = 0;
                    $formation_module->save();
                    if (isset($formation_module->formationModuleCours)) {
                        foreach ($formation_module->formationModuleCours as $formation_module_cours) {
                            $formation_module_cours->cloture = 0;
                            $formation_module_cours->save();
                            foreach ($formation_module_cours->formation_module_cours_UE as $formation_module_cours_UE) {
                                $formation_module_cours_UE->cloture = 0;
                                $formation_module_cours_UE->save();
                            }
                            foreach ($formation_module_cours->formation_module_cours_personnel as $formation_module_cours_personnel) {
                                $formation_module_cours_personnel->cloture = 0;
                                $formation_module_cours_personnel->save();
                            }
                        }
                    }
                }
            }
        } elseif ($formation->cloture == 0) {
            $formation->cloture = 1;
            $formation->save();
            $state = 'cloturée';
            $formation_actuelle = $formation;
            $formation = Formation::with(['formation_module.formationModuleCours.formation_module_cours_UE', 'formation_module.formationModuleCours.formation_module_cours_personnel'])->findOrFail($formation_actuelle->id);
            if (isset($formation->formation_module)) {
                foreach ($formation->formation_module as $formation_module) {
                    $formation_module->cloture = 1;
                    $formation_module->save();
                    if (isset($formation_module->formationModuleCours)) {
                        foreach ($formation_module->formationModuleCours as $formation_module_cours) {
                            $formation_module_cours->cloture = 1;
                            $formation_module_cours->save();
                            foreach ($formation_module_cours->formation_module_cours_UE as $formation_module_cours_UE) {
                                $formation_module_cours_UE->cloture = 1;
                                $formation_module_cours_UE->save();
                            }
                            foreach ($formation_module_cours->formation_module_cours_personnel as $formation_module_cours_personnel) {
                                $formation_module_cours_personnel->cloture = 1;
                                $formation_module_cours_personnel->save();
                            }
                        }
                    }
                }
            }
            $formation->save();
        }
        $formation->save();
        notify()->success('La formation \' ' . $formation->nom . '\' a été ' . $state . ' avec success', 'Succès');

        return redirect()->back();
    }

    public function rapport(Formation $formation)
    {
        $formation_id = $formation->id;

        // Charge la formation avec les modules et le nombre de souscriptions
        $formation = Formation::with(['modules' => function ($query) {
            $query->withCount('souscriptions');
        }])->find($formation_id);

        $modules = [];

        $totalInscriptionsCount = 0;
        $totalMontantTotalAEncaissser = 0;
        $totalPaidPrice = 0;
        $totalAbandonner = 0;

        // Itération sur chaque module de la formation
        foreach ($formation->modules as $module) {
            $montant_total_payer = 0;
            $abandonner = 0;
            foreach ($module->souscriptions as $souscription) {
                if ($souscription->comptabilite && $souscription->comptabilite->detailComptabilite) {
                    $montant_total_payer += $souscription->comptabilite->detailComptabilite->sum('payer');
                }
                if ($souscription->abandonner === 1) {
                    $abandonner += 1;
                }
            }

            $modules[] = [
                'module' => $module->nom,
                'prix' => $module->prix,
                'inscriptions_count' => $module->souscriptions_count,
                'inscrit_total_abandonnes' => $abandonner,
                'montant_total_a_encaissser' => $module->prix * $module->souscriptions_count,
                'montant_total_payer' => $montant_total_payer,
            ];

            // Calcul des totaux
            $totalInscriptionsCount += $module->souscriptions_count;
            $totalMontantTotalAEncaissser += $module->prix * $module->souscriptions_count;
            $totalPaidPrice += $montant_total_payer;
            $totalAbandonner += $abandonner;
        }

        return view('dashboard.formation.rapport', compact('modules', 'formation', 'totalInscriptionsCount', 'totalMontantTotalAEncaissser', 'totalPaidPrice', 'totalAbandonner'));
    }
    public function rapportpdf(Formation $formation)
    {
        $formation_id = $formation->id;

        // Charge la formation avec les modules et le nombre de souscriptions
        $formation = Formation::with(['modules' => function ($query) {
            $query->withCount('souscriptions');
        }])->find($formation_id);

        $modules = [];

        $totalInscriptionsCount = 0;
        $totalMontantTotalAEncaissser = 0;
        $totalPaidPrice = 0;
        $totalAbandonner = 0;

        // Itération sur chaque module de la formation
        foreach ($formation->modules as $module) {
            $montant_total_payer = 0;
            $abandonner = 0;
            foreach ($module->souscriptions as $souscription) {
                if ($souscription->comptabilite && $souscription->comptabilite->detailComptabilite) {
                    $montant_total_payer += $souscription->comptabilite->detailComptabilite->sum('payer');
                }
                if ($souscription->abandonner === 1) {
                    $abandonner += 1;
                }
            }

            $modules[] = [
                'module' => $module->nom,
                'prix' => $module->prix,
                'inscriptions_count' => $module->souscriptions_count,
                'inscrit_total_abandonnes' => $abandonner,
                'montant_total_a_encaissser' => $module->prix * $module->souscriptions_count,
                'montant_total_payer' => $montant_total_payer,
            ];

            // Calcul des totaux
            $totalInscriptionsCount += $module->souscriptions_count;
            $totalMontantTotalAEncaissser += $module->prix * $module->souscriptions_count;
            $totalPaidPrice += $montant_total_payer;
            $totalAbandonner += $abandonner;
        }


        // Génération du PDF
        $pdf = PDF::loadView('pdf.rapportFormation', compact('modules', 'formation', 'totalAbandonner', 'totalInscriptionsCount', 'totalMontantTotalAEncaissser', 'totalPaidPrice'))
            ->setPaper('A4');

        return $pdf->download('RapportFormation.pdf');
    }
}
