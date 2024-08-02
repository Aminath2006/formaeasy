<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Bulletins;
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
        $ues = UE::with('bulletin')->get();
        $bulletins = Bulletins::all();
        return view('dashboard.ue.index', compact('ues', 'bulletins'));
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
            'bulletin_id' => 'required|exists:bulletins,id'
        ]);

        $ue = UE::create(
            [
                'nom' => $request['nom'],
                'bulletins_id' => $request['bulletin_id'],
            ]
        );
        if ($ue) {
            return redirect()->back()->with('success', 'UE ajouté Avec Success');
        } else {
            return redirect()->back()->with('error', 'Echec de l\'ajout de l\'UE');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(UE $ue)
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
            };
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
            };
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
        ]);

        $bulletin_id = $request['bulletin_id'];

        if ($bulletin_id == 'all') {
            $ues = UE::with('bulletin')->get();
        }
        else{
            $ues = UE::where('bulletins_id', $bulletin_id)->with('bulletin')->get();
        }

        $html = view('dashboard.ue.filter', compact('ues'))->render();

        return response()->json(array('success' => true, 'html' => $html,'message' => 'Filtre Appliqué Avec Success'));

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
    public function destroy(string $id)
    {
        $ue = UE::findOrFail($id);
        $ue->delete();
        return redirect()->route('ue.index');
    }
}
