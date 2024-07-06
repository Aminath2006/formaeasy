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
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'formation_id' => 'required|exists:formations,id',
        ]);

        Plannification::create($request->all());
        $message = 'Plannification ajoutée avec succès.';
        return response()->json(['success' => true, 'message' => $message]);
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
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'formation_id' => 'required|exists:formations,id',
        ]);

        $plannification->update($request->all());

        return redirect()->route('plannification.index')->with('success', 'Plannification mise à jour avec succès.');
    }

    public function destroy(Plannification $plannification)
    {
        $plannification = Plannification::find($plannification->id);
        $plannification->delete();
        if ($plannification) {
            return response()->json(['success' => true, 'message' => 'Plannification supprimée avec succès'], 200);
        } else {
            return response()->json(['success' => false, 'error' => 'Erreur lors de la suppression de la plannification'], 500);
        }
    }
    public function getPlannification($formation_id)
    {
        $plannifications = Plannification::where('formation_id', $formation_id)->get();
        if ($plannifications->isEmpty()) {
            return response()->json(['html' => '<tr><td colspan="4">Aucune plannification trouvée pour cette formation.</td></tr>']);
        }

        $html = view('dashboard.plannification.listplannification', compact('plannifications'))->render();
        return response()->json(['html' => $html]);
    }

    public function getFormationInfo($formation_id)
    {
        $formationinfos = Formation::findOrFail($formation_id);
        $plannifications = Plannification::where('formation_id', $formation_id)->get();
        $html = view('dashboard.plannification.listplannification', compact('plannifications'))->render();

        return response()->json([
            'html' => $html,
            'formationinfos' => $formationinfos,
            'plannifications' => $plannifications
        ]);
    }
}
