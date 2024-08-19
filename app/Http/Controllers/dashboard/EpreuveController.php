<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use App\Models\FormationModuleCoursPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EpreuveController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:epreuve')->only(['index', 'getCours', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $epreuves = Epreuve::all();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->where('cloture', 0)
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc_personnel->id
            ];
        }
        foreach ($epreuves as $epreuve) {
            $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->cours;
        }
        return view('dashboard.epreuve.index', compact('epreuves', 'cours'));
    }

    public function getCours(Request $request)
    {
        $request->validate([
            'fmc_id' => 'required|exists:formation_module_cours_personnel,id',
        ]);
        $formation_module_cours_id = $request->input('fmc_id');

        $epreuves = Epreuve::where('formation_module_cours_personnel_id', $formation_module_cours_id)->get();
        $html = view('dashboard.epreuve.listEpreuve', compact('epreuves'))->render();
        // return response()->json(['formation_module_cours_id' => $formation_module_cours_id]);
        if ($epreuves->count() == 0) {
            return response()->json(['success' => false]);
        }

        return response()->json(['html' => $html, 'success' => true]);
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

        // Validation des données
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_limite' => 'required|date',
            'cours' => 'required|exists:formation_module_cours_personnels,id', // Vérifie que le cours existe dans la table formation_module_cours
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
        $epreuve->formation_module_cours_personnels_id = $request->input('cours');
        $epreuve->save();

        notify()->success('Fichier ajoutée avec succès.', 'Succès');
        return redirect()->route('epreuves.index');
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
        $epreuvess = Epreuve::with('formation_module_cours_personnels')->get();
        $epreuves = collect();
        foreach ($epreuvess as $epreuve) {
            if ($epreuve->formation_module_cours_personnels->personnels_id == Auth::user()->id) {
                $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->cours;
                $epreuves->push($epreuve);

            }
        }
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
        // Validation avec messages d'erreur personnalisés
        $request->validate([
            'file' => 'required|mimes:pdf|max:2048',
        ], [
            'file.required' => 'Le fichier est obligatoire.',
            'file.mimes' => 'Le fichier doit être un PDF.',
            'file.max' => 'Le fichier ne peut pas dépasser 2 Mo.',
        ]);
        // Gestion de l'upload du fichier
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('pdfs', 'public'); // Enregistre le fichier dans le stockage public
            $epreuve = Epreuve::findOrFail($request['id']);
            $epreuve->file = $filePath;

            $epreuve->save();
            notify()->success('Fichier ajoutée avec succès.', 'Succès');

            return redirect()->route('epreuves.edit');
        }
        notify()->error('Il y a eu un problème lors du téléchargement du fichier.', 'Erreur De Téléchargement');

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
