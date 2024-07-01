<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = Classe::all();
        return view('dashboard.classe.index', compact('classes'));
    }

    public function create()
    {

    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Classe::create($request->all());

        return redirect()->route('classe.index')->with('success', 'Classe ajoutée avec succès.');
    }

    public function show(Classe $classe)
    {
        return view('dashboard.classe.show', compact('classe'));
    }

    public function edit(Classe $classe)
    {
        $classes = Classe::all();
        return view('dashboard.classe.edit', compact('classe', 'classes'));
    }

    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $classe->update($request->all());

        return redirect()->route('classe.index')->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('classe.index')->with('success', 'Classe supprimée avec succès.');
    }
}
