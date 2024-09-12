<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Fichier;
use App\Models\FormationModuleCoursPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FichierController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fichiers = Fichier::where('isdelete', false)->where('insert_by', auth()->user()->personnel_id )->with('formation_module_cours_personnels')->get();

        return view('dashboard.fichier.index', compact('fichiers' ));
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
           // Vérifie que le cours existe dans la table formation_module_cours
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'file.required' => 'Le fichier PDF est obligatoire.',
            'file.mimes' => 'Le fichier doit être au format PDF.',
            'file.max' => 'Le fichier ne doit pas dépasser 2MB.',
        ]);
        // Gestion de l'upload du fichier
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('pdfs', 'public'); // Enregistre le fichier dans le stockage public

            // Enregistrement des données dans la base de données
            $fichier = new Fichier();
            $fichier->nom = $request->input('nom');
            $fichier->file = $filePath;
            //$fichier->formation_module_cours_personnels_id = $request->input('cours');
            $fichier->save();

            notify()->success('Ficher ajouter Avec Succès', 'Succès');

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
        notify('Fichier supprimer avec succès', 'Succes');
        return redirect()->back();
    }
}
