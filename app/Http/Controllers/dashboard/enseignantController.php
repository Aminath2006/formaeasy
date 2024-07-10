<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Formation;
use App\Models\Enseignant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\FormationModuleCoursPersonnel;

class migrationsenseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enseignants = Enseignant::all();
        return view('dashboard.enseignant.index', compact('enseignants'));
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
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'adresse' => 'nullable|string|max:1000',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation du fichier photo
        ]);


        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs('public/enseignants', $name);
            $validatedData['photo'] = $name;
        }

        Enseignant::create($validatedData);

        return redirect()->route('enseignants.index')->with('success', 'Enseignant ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enseignant $enseignant)
    {
        // Récupérer toutes les formations
        $formations = Formation::all();

        // Récupérer toutes les données de FormationModuleCoursEnseignant pour l'enseignant donné
        $data = FormationModuleCoursPersonnel::query()
            ->where('enseignant_id', $enseignant->id)
            ->with('formation', 'module', 'cours') // Charger les relations formation, module et cours
            ->get();

        // Structurer les cours par formation
        $coursParFormation = [];
        foreach ($data as $donnee) {
            $coursParFormation[$donnee->formation->id]['formation'] = $donnee->formation;
            $coursParFormation[$donnee->formation->id]['modules'][$donnee->module->id]['module'] = $donnee->module;
            $coursParFormation[$donnee->formation->id]['modules'][$donnee->module->id]['cours'][] = $donnee->cours;
        }

        return view('dashboard.enseignant.show', compact('enseignant', 'formations', 'coursParFormation'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enseignant $enseignant)
    {
        return view('dashboard.enseignant.edit', compact('enseignant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enseignant $enseignant)
    {

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:1',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'adresse' => 'required|string|max:255',
        ]);

        $enseignant->update($request->all());

        return redirect()->route('enseignants.index')->with('success', 'Enseignant modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enseignant $enseignant)
    {
        $enseignant->delete();

        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé avec succès.');
    }
}
