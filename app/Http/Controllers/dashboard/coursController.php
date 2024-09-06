<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\FormationModuleCours;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class coursController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:ajouter-cours')->only(['index', 'store', 'show']);
        $this->middleware('permission:modifier-cours')->only(['edit', 'update']);
        $this->middleware('permission:supprimer-cours')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $q = request()->input('search');
        $coursQuery = Cours::where('isdelete', false);

        // Recherche si un paramètre est fourni
        if (!empty($q)) {
            $coursQuery->where('nom', 'LIKE', '%' . $q . '%');
        }

        // Gestion de la réinitialisation
        if (request()->has('reset')) {
            return redirect()->route('cours.index');
        }

        // Gestion de l'export PDF
        if (request()->has('print')) {
            $cours = $coursQuery->get(); // Ici, pas de pagination, on récupère tout pour l'export
            $pdf = PDF::loadView('pdf.coursList', compact('cours', 'q'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('ListeCours.pdf');
        }

        // Pagination après les filtres
        $cours = $coursQuery->paginate(10); // Utilisation de paginate pour la pagination
        return view('dashboard.cours.index', compact('cours', 'q'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string'
        ],[
        'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',
        ]);
        $cours = Cours::where([['isdelete', false], ['nom', $request->nom]])->first();
        if ($cours) {
            notify()->error('Un cours avec le même nom existe déjà');
            return back();
        }
        Cours::create($validatedData);
        notify()->success('Cours Ajouter Avec Succès', 'Succès',);
        return redirect()->route('cours.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cours $cour)
    {
        return view('dashboard.cours.show', compact('cour'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cours $cour)
    {
        $q = request()->input('search');
        $coursQuery = Cours::where('isdelete', false);
        $message = "Aucune donnée dans le tableau.";
        if (count($coursQuery->get()) > 0) {
            $message = "";
        }

        // Recherche si un paramètre est fourni
        if (!empty($q)) {
            $coursQuery->where('nom', 'LIKE', '%' . $q . '%');
        }
        // Gestion de la réinitialisation
        if (request()->has('reset')) {
            return redirect()->route('cours.index');
        }

        // Gestion de l'export PDF
        if (request()->has('print')) {
            $cours = $coursQuery->get(); // Ici, pas de pagination, on récupère tout pour l'export
            $pdf = PDF::loadView('pdf.coursList', compact('cours', 'q'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('ListeCours.pdf');
        }

        // Pagination après les filtres
        $cours = $coursQuery->paginate(10); // Utilisation de paginate pour la pagination
        return view('dashboard.cours.edit', compact('cour', 'cours', 'message'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cours $cour)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string'
        ],[
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',
        ]);
        $cours = Cours::where([['isdelete', false], ['nom', $request->nom]])->first();
        if ($cours && $cours->id != $cour->id) {
            notify()->error('Un cours avec le même nom et  existe déjà');
            return back();
        }
        $cour->update($validatedData);
        notify()->success('Cours mis à jour avec succès.', 'Succès');

        return redirect()->route('cours.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cours $cour)
    {
        $formation_module_cours = FormationModuleCours::where('cours_id', $cour->id)->first();
        if (!$formation_module_cours) {
            $cour->isdelete = true;
            $cour->save();
            notify()->success('Cours Supprimer avec succès', 'Succès');
            return redirect()->route('cours.index');
        }

        notify()->error('Ce cours est déja relié â un module', 'Erreur');

        return redirect()->route('cours.index');
    }

    public function cours_search(Request $request)
    {
        $search = $request->input('search_text');
        $cours = Cours::where('nom', 'like', '%' . $search . '%')->get();
        $message = "Aucun cours ne correspond à votre recherche.";
        if (count($cours) > 0) {
            $message = "";
        }
        return view('dashboard.cours.index', compact('cours', 'message'));
    }

    public function exportPdf()
    {
        $cours = Cours::all();

        $pdf = PDF::loadView('dashboard.cours.pdf', compact('cours'))->setPaper('A4', 'landscape');

        return $pdf->download('cours.pdf');
    }
}
