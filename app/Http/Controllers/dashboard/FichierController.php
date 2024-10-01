<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Fichier;
use Barryvdh\DomPDF\PDF;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FormationModuleCoursPersonnel;

class FichierController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        // Vérifier si l'utilisateur connecté a un rôle parmi 'SuperAdmin', 'Admin', 'Sécretaire', ou 'Comptable'
        if (Auth::user()->roles->whereIn('name', ['SuperAdmin', 'Admin', 'Sécretaire', 'Comptable'])->isNotEmpty()) {
            $fichiers = Fichier::where('isdelete', false)->get();
        }

        // Si l'utilisateur a le rôle 'Personnel', effectuer un traitement spécifique
        if (Auth::user()->roles->contains('name', 'Enseignant')) {
            // Récupérer les fichiers créés par l'utilisateur connecté
            $fichiers = Fichier::where('isdelete', false)
                ->where('insert_by', auth()->user()->personnel_id)
                ->with('formation_module_cours_personnels')
                ->get();
        }

        // Retourner la vue avec les fichiers récupérés
        return view('dashboard.fichier.index', compact('fichiers'));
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

    public function fichier_pdfs($id)
    {
        // Récupérer les données du fichier avec l'ID spécifié
        $pdfdata = Fichier::findOrFail($id);

        // Chemin du fichier PDF
        $filePath = storage_path('app/public/' . $pdfdata->file); // Assurez-vous que le chemin correspond à l'endroit où les fichiers PDF sont stockés

        // Vérification de l'existence du fichier
        if (!file_exists($filePath)) {
            notify('error', 'Le fichier n\'existe pas.');
            return redirect()->back();
        }

        // Vérifier si le bouton 'ViewBtn' a été cliqué pour visualiser le fichier
        if (isset($_GET["ViewBtn"])) {
            return response()->file($filePath);
        }

        // Vérifier si le bouton 'downloadBtn' a été cliqué pour télécharger le fichier
        if (isset($_GET["downloadBtn"])) {
            return response()->download($filePath);
        }

        // Redirection par défaut en cas d'absence de bouton
        return redirect()->back()->with('error', 'Aucune action sélectionnée.');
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
