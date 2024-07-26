<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Epreuve;
use App\Models\Fichier;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FormationModuleCours;
use Illuminate\Support\Facades\Auth;
use App\Models\FormationModuleCoursPersonnel;

class EpreuveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $epreuves = Epreuve::all();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }

        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $cours = Cours::where('nom', 'LIKE', '%' . $q . '%');
            $formation_module_cours_personnel = [];
            foreach ($cours as $cour) {
                $fmcs = FormationModuleCours::where('cours_id', $cour->id);
                foreach ($fmcs as $fmc) {
                    $fmcp = FormationModuleCoursPersonnel::where('formation_module_cours_id', $fmc->id);
                    foreach ($fmcp as $fmc_p) {
                        $formation_module_cours_personnel[] = ['id' => $fmc_p->id];
                    }
                }
            }
        }
        if (isset($_GEt['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('module.index');
        }

        return view('dashboard.epreuve.index', compact('epreuves', 'cours'));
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
     */ public function store(Request $request)
    {

        // Validation des données
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_limite' => 'required|date',
            'cours' => 'required|exists:formation_module_cours,id', // Vérifie que le cours existe dans la table formation_module_cours
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'cours.required' => 'Le cours est obligatoire.',
            'cours.exists' => 'Le cours sélectionné est invalide.',
        ]);
        // Gestion de l'upload du fichier

        // Enregistrement des données dans la base de données
        $epreuve = new Epreuve();
        $epreuve->nom = $request->input('nom');
        $epreuve->date_limite = $request->input('date_limite');
        $epreuve->formation_module_cours_id = $request->input('cours');
        $epreuve->save();
        return redirect()->route('epreuves.index')->with('success', 'Fichier ajoutée avec succès.');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $epreuves = Epreuve::all();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('personnels_id', Auth::user()->personnel_id)
            ->with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }

        return view('dashboard.epreuve.edit', compact('epreuves', 'cours'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf|max:2048',
        ]);
        // Gestion de l'upload du fichier
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('pdfs', 'public'); // Enregistre le fichier dans le stockage public
            $epreuve = Epreuve::findOrFail($request['id']);
            $epreuve->file = $filePath;

            $epreuve->save();
            return redirect()->route('epreuves.edit')->with('success', 'Fichier ajoutée avec succès.');
        }
        return back()->with('error', 'Il y a eu un problème lors du téléchargement du fichier.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
