<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Formation;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\FormationModuleCoursPersonnel;

class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::all();
        return view('dashboard.personnel.index', compact('personnels'));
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

        Personnel::create($validatedData);

        return redirect()->route('personnels.index')->with('success', 'Personnel ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Personnel $personnel)
    {
        // Récupérer toutes les formations
        $formations = Formation::all();

        // Récupérer toutes les données de FormationModuleCoursPersonnel pour l'personnel donné
        $data = FormationModuleCoursPersonnel::query()
            ->where('personnel_id', $personnel->id)
            ->with('formation', 'module', 'cours') // Charger les relations formation, module et cours
            ->get();

        // Structurer les cours par formation
        $coursParFormation = [];
        foreach ($data as $donnee) {
            $coursParFormation[$donnee->formation->id]['formation'] = $donnee->formation;
            $coursParFormation[$donnee->formation->id]['modules'][$donnee->module->id]['module'] = $donnee->module;
            $coursParFormation[$donnee->formation->id]['modules'][$donnee->module->id]['cours'][] = $donnee->cours;
        }

        return view('dashboard.personnel.show', compact('personnel', 'formations', 'coursParFormation'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personnel $personnel)
    {
        return view('dashboard.personnel.edit', compact('personnel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personnel $personnel)
    {

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:1',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'adresse' => 'required|string|max:255',
        ]);

        $personnel->update($request->all());

        return redirect()->route('personnels.index')->with('success', 'Personnel modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personnel $personnel)
    {
        $personnel->delete();

        return redirect()->route('personnels.index')->with('success', 'Personnel supprimé avec succès.');
    }



}
