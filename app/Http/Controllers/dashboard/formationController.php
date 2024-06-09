<?php

namespace App\Http\Controllers\dashboard;


use App\Models\Formation;
use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Http\Controllers\Controller;

class formationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::all();
        $formations = Formation::with('categories')->get();
        return view('dashboard.formations', compact('categories', 'formations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'formation_category_id' => 'required|exists:formation_categories,id',
            'prix' => 'nullable|numeric',
        ]);

        Formation::create($validatedData);

        return redirect()->route('formations.index')->with('success', 'Formation ajoutée avec succès.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formation = Formation::findOrFail($id);

        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'formation_category_id' => 'required|exists:formation_categories,id',
            'prix' => 'nullable|numeric',
        ]);

        $formation->update($validatedData);

        return redirect()->route('formations.index')->with('success', 'Formation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        return redirect()->route('formations.index')->with('success', 'Formation supprimée avec succès.');
    }
}
