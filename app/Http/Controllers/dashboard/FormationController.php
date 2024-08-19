<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\alert;

class FormationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ajouter-formation')->only(['create', 'store', 'index', 'show']);
        $this->middleware('permission:modifier-formation')->only(['edit', 'update']);
        $this->middleware('permission:supprimer-formation')->only('destroy');
    }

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
            $formations = Formation::where('nom', 'LIKE', '%' . $q . '%')->where('isdelete', false)->paginate(10);
            $pdf = PDF::loadView('pdf.formationList', compact('formations', 'q'))
                ->setPaper('A4');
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
            'nom' => 'required|string|max:255|unique:formations,nom',
            'description' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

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
        $modules = Module::all();
        $formations = Formation::paginate(10);
        return view('dashboard.formation.edit', compact('formation', 'formations', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formation $formation)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $formation->update([
            'nom' => $validatedData['nom'],
            'Description' => $validatedData['Description'],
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
        $formation_module = FormationModule::where('formation_id', $formation->id)->first();
        if (!$formation_module) {
            $formation->isdelete = true;
            $formation->save();
            notify()->success('Formation Supprimer avec succès', 'Succès');
            return redirect()->route('formations.index');
        }

        notify()->warning('Cette formation ne peut être supprimer', 'Erreur');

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

        $formation = Formation::with(['modules' => function ($query) {
            $query->withCount('souscriptions');
        }])->find($formation_id);
        $data = [];
        $formation_modules = $formation->formation_module;

        // Sous-requête pour obtenir les dernières entrées de la table comptabilité
        $latestComptabilites = DB::table('comptabilites as c1')
            ->select('c1.*')
            ->join(DB::raw('(SELECT etudiants_id, souscriptions_id, MAX(id) AS max_id FROM comptabilites GROUP BY etudiants_id, souscriptions_id) as c2'), function ($join) {
                $join->on('c1.etudiants_id', '=', 'c2.etudiants_id')
                    ->on('c1.souscriptions_id', '=', 'c2.souscriptions_id')
                    ->on('c1.id', '=', 'c2.max_id');
            });

        // Calculer le prix total en rejoignant les dernières entrées avec les autres tables
        $paidPrice = DB::table('formations as f')
            ->join('formation_module as fm', 'f.id', '=', 'fm.formation_id')
            ->join('souscriptions as s', 'fm.id', '=', 's.formation_module_id')
            ->joinSub($latestComptabilites, 'latest_comptabilites', function ($join) {
                $join->on('s.id', '=', 'latest_comptabilites.souscriptions_id');
            })
            ->where('f.id', $formation_id)
            ->sum('latest_comptabilites.payer');

        $data['paidPrice'] = $paidPrice;
        $data['modules'] = [];
        foreach ($formation->modules as $module) {
            foreach ($module->souscriptions as $mont) {
                $data['modules'][] = [
                    'module' => $module->nom,
                    'prix' => $module->prix,
                    'inscriptions_count' => $module->souscriptions_count,
                    'montant_total_a_encaissser' => $module->prix * $module->souscriptions_count,
                    'montant_total_payer' => $mont->comptabilite->detailComptabilite->sum('payer'),
                ];
            }
        }
        return view('dashboard.formation.rapport', compact('data', 'formation'));
    }

    public function rapportpdf(Formation $formation)
    {
        $formation_id = $formation->id;

        $formation = Formation::with(['modules' => function ($query) {
            $query->withCount('souscriptions');
        }])->find($formation_id);
        $data = [];
        $formation_modules = $formation->formation_module;

        // Sous-requête pour obtenir les dernières entrées de la table comptabilité
        // $latestComptabilites = DB::table('comptabilites as c1')
        //     ->select('c1.*')
        //     ->join(DB::raw('(SELECT etudiants_id, souscriptions_id, MAX(id) AS max_id FROM comptabilites GROUP BY etudiants_id, souscriptions_id) as c2'), function ($join) {
        //         $join->on('c1.etudiants_id', '=', 'c2.etudiants_id')
        //             ->on('c1.souscriptions_id', '=', 'c2.souscriptions_id')
        //             ->on('c1.id', '=', 'c2.max_id');
        //     });

        // // Calculer le prix total en rejoignant les dernières entrées avec les autres tables
        // $paidPrice = DB::table('formations as f')
        //     ->join('formation_module as fm', 'f.id', '=', 'fm.formation_id')
        //     ->join('souscriptions as s', 'fm.id', '=', 's.formation_module_id')
        //     ->joinSub($latestComptabilites, 'latest_comptabilites', function ($join) {
        //         $join->on('s.id', '=', 'latest_comptabilites.souscriptions_id');
        //     })
        //     ->where('f.id', $formation_id)
        //     ->sum('latest_comptabilites.payer');

        // $data['paidPrice'] = $paidPrice;
        $data['modules'] = [];
        foreach ($formation->modules as $module) {
            foreach ($module->souscriptions as $mont) {
                $data['modules'][] = [
                    'module' => $module->nom,
                    'prix' => $module->prix,
                    'inscriptions_count' => $module->souscriptions_count,
                    'montant_total_a_encaissser' => $module->prix * $module->souscriptions_count,
                    'montant_total_payer' => $mont->comptabilite->detailComptabilite->sum('payer'),
                ];
            }
        }
        dd($data['modules']);
        $pdf = PDF::loadView('pdf.rapportFormation', compact('data', 'formation'))->setPaper('A4');
        return $pdf->download('Rapport-Formation.pdf');
    }
}
