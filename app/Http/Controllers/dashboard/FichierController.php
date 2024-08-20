<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Fichier;
use App\Models\FormationModuleCoursPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FichierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:fichier')->only(['index', 'create', 'store', ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fichierss = Fichier::where('isdelete', false)->with('formation_module_cours_personnels')->get();
        $fichiers = collect();
        foreach ($fichierss as $fichier) {
            if ($fichier->formation_module_cours_personnels->personnels_id == Auth::user()->personnel_id) {
                $fichier->cours = $fichier->formation_module_cours_personnels->formation_module_cours->cours;
                $fichiers->push($fichier);

            }
        }

        foreach ($fichiers as $fichier) {
            $fichier->cours = $fichier->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom . ' | ' . $fichier->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom . '|' . $fichier->formation_module_cours_personnels->formation_module_cours->cours->nom;
        }
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('personnels_id', Auth::user()->personnel_id)
            ->where('cloture', 0)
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
                'id' => $fmc_personnel->id
            ];
        }

        return view('dashboard.fichier.index', compact('fichiers', 'cours'));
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
            'file' => 'required|mimes:pdf|max:2048',
            'cours' => 'required|exists:formation_module_cours,id', // Vérifie que le cours existe dans la table formation_module_cours
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'file.required' => 'Le fichier PDF est obligatoire.',
            'file.mimes' => 'Le fichier doit être au format PDF.',
            'file.max' => 'Le fichier ne doit pas dépasser 2MB.',
            'cours.required' => 'Le cours est obligatoire.',
            'cours.exists' => 'Le cours sélectionné est invalide.',
        ]);
        // Gestion de l'upload du fichier
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('pdfs', 'public'); // Enregistre le fichier dans le stockage public

            // Enregistrement des données dans la base de données
            $fichier = new Fichier();
            $fichier->nom = $request->input('nom');
            $fichier->file = $filePath;
            $fichier->formation_module_cours_personnels_id = $request->input('cours');
            $fichier->save();

            notify()->success('Cours Ajouter Avec Succès', 'Succès');

            return redirect()->route('fichiers.index');
        }

                notify()->error('Il y a eu un problème lors du téléchargement du fichier.', 'Erreur');

        return back();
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
    public function destroy(Fichier $fichier)
    {

        $fichier->isdelete = true;
        $fichier->save();
        notify('Fichier Supprimer Avec Success', 'Succes');
        return redirect()->back();
    }
}
