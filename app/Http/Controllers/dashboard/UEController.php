<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Bulletins;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\FormationModuleCoursUE;
use App\Models\UE;
use Illuminate\Http\Request;

class UEController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ues = UE::with('bulletin')->with(['formation_module.formation', 'formation_module.module'])
            ->where('isdelete', false)
            ->get();
        $bulletins = Bulletins::where('isdelete', false)->with('formations')->get();
        $formation_modules = FormationModule::where('cloture', 0)
            ->where('isdelete', 0)
            ->get();
        $formations_modules = [];
        foreach ($formation_modules as $formation_module) {
            $formations_modules[] = [
                'id' => $formation_module->id,
                'name' => $formation_module->formation->nom . ' || ' . $formation_module->module->nom,
            ];
        }

        return view('dashboard.ue.index', compact('ues', 'bulletins', 'formations_modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'bulletin_id' => 'required|exists:bulletins,id',
            'formation_module_id' => 'required|exists:formation_module,id',
        ]);

        $ue = UE::create(
            [
                'nom' => $request['nom'],
                'bulletins_id' => $request['bulletin_id'],
                'formation_modules_id' => $request['formation_module_id'],
            ]
        );
        if ($ue) {
            notify()->success('UE ajouté Avec Success', 'Succès');

            return redirect()->back();
        } else {
            notify()->error('Echec de l\'ajout de l\'UE', 'Succès');

            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(UE $ue)
    {

        $formation_module_cours = FormationModuleCours::with('formation_module')
            ->where('formation_module_id', $ue->formation_modules_id)
            ->whereDoesntHave('formation_module_cours_UE')
            ->get();

        $cours = [];
        $tables = [];

        // Récupérer les cours sans UE associée
        foreach ($formation_module_cours as $fmc) {
            // Si aucune association, ajouter le cours à la liste des cours sans UE
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;

            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'cours_nom' => $coursName,
                'id' => $fmc->id
            ];
        }

        // Récupérer les cours avec UE associée
        $fmceWithUE = FormationModuleCours::with('formation_module')
            ->where('formation_module_id', $ue->formation_modules_id)
            ->whereHas('formation_module_cours_UE', function ($query) use ($ue) {
                $query->where('UE_id', $ue->id);
            })
            ->get();

        foreach ($fmceWithUE as $fmc) {
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;

            $tables[] = [
                'formation' => $formationName,
                'cours' => $coursName,
                'cours_id' => $fmc->cours->id,
                'module' => $moduleName,
                'id' => $fmc->id,
            ];
        }

        return view('dashboard.ue.show', compact('ue', 'cours', 'tables'));
    }

    public function getCoursAndTables(UE $ue)
    {
        $formation_module_cours = FormationModuleCours::all();
        $cours = [];
        $tables = [];
        foreach ($formation_module_cours as $fmc) {
            $fmce = FormationModuleCoursUE::where('formation_module_cours_id', $fmc->id)->where('UE_id', $ue->id)->get();
            if ($fmce->isEmpty()) {
                $coursName = $fmc->cours->nom;
                $moduleName = $fmc->formation_module->module->nom;
                $formationName = $fmc->formation_module->formation->nom;
                $cours[] = [
                    'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                    'cours_nom' => $coursName,
                    'id' => $fmc->id
                ];
            } else {
                $coursName = $fmc->cours->nom;
                $moduleName = $fmc->formation_module->module->nom;
                $formationName = $fmc->formation_module->formation->nom;
                $tables[] = [
                    'formation' => $formationName,
                    'cours' => $coursName,
                    'module' => $moduleName,
                    'id' => $fmc->id,
                ];
            }
            ;
        }

        return response()->json(array('success' => true, 'cours' => $cours, 'tables' => $tables));
    }

    public function addOrDeleteCoursUE(Request $request)
    {
        $request->validate([
            'ue_id' => 'required|exists:u_e_s,id',
            'fmc_id' => 'required|exists:formation_module_cours,id',
        ]);

        $fmc_id = $request['fmc_id'];
        $ue_id = $request['ue_id'];
        $ue = UE::findOrFail($ue_id);

        $fmcue = FormationModuleCoursUE::where('UE_id', $ue_id)->where('formation_module_cours_id', $fmc_id)->first();

        if (isset($fmcue)) {
            $fmcue->delete();

            return response()->json(array('success' => true, 'message' => 'Cours Retire Avec Success'));
        } else {
            $fmcue = FormationModuleCoursUE::create([
                'UE_id' => $ue_id,
                'formation_module_cours_id' => $fmc_id
            ]);
            return response()->json(array('success' => true, 'message' => 'Cours Ajouter Avec Success'));
        }
    }

    public function filter(Request $request)
    {
        $request->validate([
            'bulletin_id' => 'required',
            'formation_module_id' => 'required',
        ]);

        $bulletin_id = $request['bulletin_id'];
        $formation_module_id = $request['formation_module_id'];

        if ($bulletin_id == 'all') {
            if ($formation_module_id == 'all') {
                $ues = UE::with('bulletin')->with('formation_module')->get();
            } else {
                $ues = UE::with('bulletin')->where('formation_modules_id', $formation_module_id)->with('formation_module')->get();
            }
        } else {
            if ($formation_module_id == 'all') {
                $ues = UE::where('bulletins_id', $bulletin_id)->with('bulletin')->with('formation_module')->get();
            } else {
                $ues = UE::where('bulletins_id', $bulletin_id)->with('bulletin')->with('formation_module')->where('formation_modules_id', $formation_module_id)->get();
            }
        }

        $html = view('dashboard.ue.filter', compact('ues'))->render();

        return response()->json(array('success' => true, 'html' => $html));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UE $ue)
    {
        $fmce = FormationModuleCoursUE::where('UE_id', $ue->id)->exists();
        if ($fmce) {
            notify()->warning('Cet UE ne peut-être supprimer, il contient des cours.', 'Avertissement');
            return redirect()->route('ue.index');
        }
        $ue->isdelete = true;
        $ue->save();
        notify()->success('UE supprimé avec succès', 'Suppression');
        return redirect()->route('ue.index');
    }
}
