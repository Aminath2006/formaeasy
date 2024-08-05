<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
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
        $ues = UE::all();
        return view('dashboard.ue.index', compact('ues'));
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
        ]);

        $ue = UE::create(
            [
                'nom' => $request['nom'],
            ]
        );
        if ($ue) {
            return response()->json(['success' => true, 'message' => 'UE ajouté Avec Success']);
        } else {
            return response()->json(['success' => false, 'message' => 'Echec de l\'ajout de l\'UE']);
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
        //
    }
}
