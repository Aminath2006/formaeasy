<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use Illuminate\Http\Request;
use App\Models\Plannification;
use App\Http\Controllers\Controller;

class PlannificationController extends Controller
{
    public function index()
    {
        $plannifications = Plannification::all();
        $formations = Formation::all();
        return view('dashboard.plannification.index', compact('plannifications', 'formations'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'formation_id' => 'required|exists:formations,id',
        ]);

        Plannification::create($request->all());

        return redirect()->route('plannification.index')->with('success', 'Plannification créée avec succès.');
    }

    public function show(Plannification $plannification)
    {
        return view('dashboard.plannification.show', compact('plannification'));
    }

    public function edit(Plannification $plannification)
    {
        $formations = Formation::all();
        return view('dashboard.plannification.edit', compact('plannification', 'formations'));
    }

    public function update(Request $request, Plannification $plannification)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'formation_id' => 'required|exists:formations,id',
        ]);

        $plannification->update($request->all());

        return redirect()->route('plannification.index')->with('success', 'Plannification mise à jour avec succès.');
    }

    public function destroy(Plannification $plannification)
    {
        $plannification->delete();
        return redirect()->route('plannification.index')->with('success', 'Plannification supprimée avec succès.');
    }
}
