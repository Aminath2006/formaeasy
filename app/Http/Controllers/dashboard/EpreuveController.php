<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Epreuve;
use App\Models\FormationModuleCoursPersonnel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EpreuveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ajout de la condition where('isdelete', false)
        $epreuves = Epreuve::where('isdelete', false)->get();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->where('isdelete', false) // Ajout de la condition ici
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
            $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom . '|' . $epreuve->formation_module_cours_personnels->formation_module_cours->cours->nom;
        }

        return view('dashboard.epreuve.index', compact('epreuves', 'cours'));
    }
    public function getCours(Request $request)
    {
        if ($request->fmc_id === 'all') {
            $request->validate([
                'fmc_id' => 'required',
            ]);
            $epreuves = Epreuve::where('isdelete', false)->get();

        } else {
        $request->validate([
            'fmc_id' => 'required|exists:formation_module_cours_personnels,id',
        ]);
        $formation_module_cours_id = $request->input('fmc_id');
            $epreuves = Epreuve::where('isdelete', false)
                ->where('formation_module_cours_personnels_id', $formation_module_cours_id)
                ->get();
        }

        $html = view('dashboard.epreuve.listEpreuve', compact('epreuves'))->render();

        if ($request->user_type) {
            foreach ($epreuves as $epreuve) {
                $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom . '|' . $epreuve->formation_module_cours_personnels->formation_module_cours->cours->nom;
            }
            $html = view('dashboard.epreuve.listEpreuveAdmin', compact('epreuves'))->render();
        }

        if ($epreuves->count() == 0) {
            return response()->json(['success' => false]);
        }

        return response()->json(['html' => $html, 'success' => true]);
    }

    public function getCoursPersonnel(Request $request)
    {
        $queryEpreuves = Epreuve::where('isdelete', false)
            ->whereHas('formation_module_cours_personnels', function ($query) {
                $query->where('personnels_id', Auth::user()->personnel_id);
            });


        if ($request->fmc_id !== null) {
            $request->validate([
                'fmc_id' => 'required|exists:formation_module_cours_personnels,id',
            ]);
            $queryEpreuves =  Epreuve::where('isdelete', false)->where('formation_module_cours_personnels_id', $request->input('fmc_id'));
        }


        $epreuves = $queryEpreuves->get();

        foreach ($epreuves as $epreuve) {
            $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom . '|' . $epreuve->formation_module_cours_personnels->formation_module_cours->cours->nom;
        }

        $html = view('dashboard.epreuve.listEpreuve', compact('epreuves'))->render();

        if ($epreuves->count() == 0) {
            return response()->json(['success' => false]);
        }

        return response()->json(['html' => $html, 'success' => true,'data'=>$epreuves]);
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
            'cours' => 'required|exists:formation_module_cours_personnels,id', // Vérifie que le cours existe
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'cours.required' => 'Le cours est obligatoire.',
            'cours.exists' => 'Le cours sélectionné est invalide.',
        ]);

        // Vérification si une épreuve avec le même nom et le même cours existe déjà
        $existingEpreuve = Epreuve::where('nom', $request->nom)
            ->where('formation_module_cours_personnels_id', $request->cours)
            ->where('isdelete', false) // Vérifie que l'épreuve n'est pas supprimée
            ->first();

        if ($existingEpreuve) {
            notify()->error('Une Epreuve du même nom existe déjà pour ce cours', 'Avertissement');
            return redirect()->back();
        }

        // Enregistrement des données dans la base de données
        $epreuve = new Epreuve();
        $epreuve->nom = $request->input('nom');
        $epreuve->date_limite = $request->input('date_limite');
        $epreuve->formation_module_cours_personnels_id = $request->input('cours');
        $epreuve->save();

        notify()->success('Epreuve ajoutée avec succès.', 'Succès');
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
    public function personnel_view()
    {
        // Ajout de la condition where('isdelete', false)
        $epreuvess = Epreuve::with('formation_module_cours_personnels')->where('isdelete', false)->get();
        $epreuves = collect();
        foreach ($epreuvess as $epreuve) {
            if ($epreuve->formation_module_cours_personnels->personnels_id == Auth::user()->personnel_id) {
                $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom . '|' . $epreuve->formation_module_cours_personnels->formation_module_cours->cours->nom;
                $epreuves->push($epreuve);
            }
        }

        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('personnels_id', Auth::user()->personnel_id)
            ->where('isdelete', false) // Ajout de la condition ici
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

        return view('dashboard.epreuve.edit', compact('epreuves', 'cours'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function personnel_store(Request $request)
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

        }
        return back();
    }

    public function edit(Epreuve $epreuve)
    {
        $epreuv = $epreuve;

        // Ajout de la condition where('isdelete', false)
        $epreuves = Epreuve::where('isdelete', false)->get();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->where('isdelete', false) // Ajout de la condition ici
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
            $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom . '|' . $epreuve->formation_module_cours_personnels->formation_module_cours->cours->nom;
        }

        $epreuve = $epreuv;
        return view('dashboard.epreuve.update', compact('epreuves', 'cours', 'epreuve'));
    }

    public function update(Request $request, Epreuve $epreuve)
    {
        // Validation des données d'entrée
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_limite' => 'required|date',
            'formation_module_cours_personnels_id' => 'required|exists:formation_module_cours_personnels,id',
        ]);

        // Vérifier si une autre épreuve existe avec le même nom pour le même cours
        $existingEpreuve = Epreuve::where('nom', $request->nom)
            ->where('formation_module_cours_personnels_id', $epreuve->formation_module_cours_personnels_id)
            ->where('id', '!=', $epreuve->id) // Exclut l'épreuve actuelle de la recherche
            ->where('isdelete', false) // Optionnel si vous avez une colonne `isdelete`
            ->first();

        if ($existingEpreuve) {
            notify()->error('Une Epreuve du même nom existe déjà pour ce cours', 'Avertissement');
            return redirect()->back();
        }

        // Mise à jour des données de l'épreuve
        $epreuve->update($request->only(['nom', 'date_limite','formation_module_cours_personnels_id']));

        notify()->success('Epreuve modifiée avec succès.', 'Succès');
        return redirect()->route('epreuves.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Epreuve $epreuve)
    {
        if ($epreuve->file != null) {
            notify()->error('Cette Epreuve Ne Peut-être supprimé');
            return redirect()->back();
        }
        $epreuve->isdelete = true;
        $epreuve->save();
        notify('Epreuve Supprimer Avec Success', 'Succes');
        return redirect()->back();
    }

    public function export(Request $request)
    {
        // Récupération des épreuves en fonction du paramètre fmcp
        if ($request->fmcp === 'all') {
            $epreuves = Epreuve::where('isdelete', false);
        } else {
            $request->validate([
                'fmcp' => 'required|exists:formation_module_cours_personnels,id',
            ]);
            $formation_module_cours_id = $request->input('fmcp');
            $epreuves = Epreuve::where('isdelete', false)
                ->where('formation_module_cours_personnels_id', $formation_module_cours_id);
        }

        // Filtrer les épreuves par personnel si nécessaire
        if ($request->is_personnel == 1) {
            $epreuves = $epreuves ->whereHas('formation_module_cours_personnels', function ($query) {
                $query->where('personnels_id', Auth::user()->personnel_id);
            });
        }

        // Exécuter la requête et récupérer les résultats
        $epreuves = $epreuves->get();

        // Ajouter des informations sur le cours pour chaque épreuve
        foreach ($epreuves as $epreuve) {
            $epreuve->cours = $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->formation->nom
                . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->formation_module->module->nom
                . ' | ' . $epreuve->formation_module_cours_personnels->formation_module_cours->cours->nom;
        }

        // Générer le PDF
        $pdf = PDF::loadView('pdf.epreuveList', compact('epreuves'))
            ->setPaper('A4');

        return $pdf->download('ListeEpreuve.pdf');
    }

    public function epreuve_pdfs($id)
    { 
        // Récupérer les données du epreuve avec l'ID spécifié
        $pdfdata = Epreuve::findOrFail($id);

        // Chemin du epreuve PDF
        $filePath = storage_path('app/public/' . $pdfdata->file); // Assurez-vous que le chemin correspond à l'endroit où les epreuves PDF sont stockés

        // Vérification de l'existence du epreuve
        if (!file_exists($filePath)) {
            notify('error', 'Le epreuve n\'existe pas.');
            return redirect()->back();
        }

        // Vérifier si le bouton 'ViewBtn' a été cliqué pour visualiser le epreuve
        if (isset($_GET["ViewBtn"])) {
            return response()->file($filePath);
        }

        // Vérifier si le bouton 'downloadBtn' a été cliqué pour télécharger le epreuve
        if (isset($_GET["downloadBtn"])) {
            return response()->download($filePath);
        }

        // Redirection par défaut en cas d'absence de bouton
        return redirect()->back()->with('error', 'Aucune action sélectionnée.');
    }


}
