<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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
        $cours = Cours::all();
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $cours = Cours::where('nom', 'LIKE', '%' . $q . '%')->paginate(8);

        }
        if (isset($_GEt['reset'])) {
            $_GEt['search'] = null;
            return redirect()->route('cours.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $cours = Cours::where('nom', 'LIKE', '%' . $q . '%')->paginate(8);
            $pdf = PDF::loadView('pdf.coursList', compact('cours', 'q'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('ListeCours.pdf');
        }
        return view('dashboard.cours.index', compact('cours', 'q'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'nullable|string'
        ]);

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
        $cours = Cours::all();
        $message = "Aucune donnée dans le tableau.";
        if (count($cours) > 0) {
            $message = "";
        }
        return view('dashboard.cours.edit', compact('cour', 'cours', 'message'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cours $cour)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'nullable|string'
        ]);

        $cour->update($validatedData);

        notify()->success('Cours Ajouter Avec Succès', 'Succès');

                notify()->success('Cours mis à jour avec succès.', 'Succès');

        return redirect()->route('cours.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cours $cour)
    {
        $cour->delete();

        notify()->error('Cours Supprimer', 'Suppression');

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
