<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Module;
use App\Models\Formation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FormationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formations = Formation::with('modules')->get();
        $modules = Module::all();
        return view('dashboard.formation.index', compact('formations', 'modules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'prix' => 'required|numeric',
             'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $formation = Formation::create([
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'],
            'date_debut' => $validatedData['date_debut'],
            'date_fin' => $validatedData['date_fin'],
            'prix' => $validatedData['prix'],
        ]);
        $formation->modules()->attach($request->input('modules'));

        return redirect()->route('formations.index')->with('success', 'Formation ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Formation $formation)
    {
        $modules = Module::all();
        $formation->load('modules');
        $formationRessources = Formation::with('ressources')->findOrFail($formation->id);
        foreach ($modules as $module) {
            $module->existe = $formation->modules->contains('id', $module->id);
        }
        $listemodulesFormation = $formation->modules;

        return view('dashboard.formation.show', compact('formation', 'modules', 'listemodulesFormation', 'formationRessources'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Formation $formation)
    {
        $modules = Module::all();
        $formations = Formation::all();
        return view('dashboard.formation.edit', compact('formation', 'formations', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formation $formation)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'prix' => 'nullable|numeric',
             'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $formation->update([
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'],
            'date_debut' => $validatedData['date_debut'],
            'date_fin' => $validatedData['date_fin'],
            'prix' => $validatedData['prix'],
        ]);
        $formation->modules()->sync($request->input('modules'));

        return redirect()->route('formations.index')->with('success', 'Formation mise à jour avec succès.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        return redirect()->route('formations.index')->with('success', 'Formation supprimée avec succès.');
    }
}
