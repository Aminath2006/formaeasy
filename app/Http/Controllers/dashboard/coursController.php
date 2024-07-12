<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class coursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cours = Cours::all();
        return view('dashboard.cours.index', compact('cours'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Cours::create($validatedData);

        return redirect()->route('cours.index')->with('success', 'Cours ajouté avec succès.');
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
        return view('dashboard.cours.edit', compact('cour', 'cours'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cours $cour)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $cour->update($validatedData);

        return redirect()->route('cours.index')->with('success', 'Cours mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cours $cour)
    {
        $cour->delete();

        return redirect()->route('cours.index')->with('success', 'Cours supprimé avec succès.');
    }
}
