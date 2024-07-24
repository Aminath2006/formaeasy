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

        Plannification::create([
            'nom' => $request['nom'],
            'date_debut' => $request['date_debut'],
            'date_fin' => $request['date_fin'],
            'is_sous_plannification' => $request['is_sous_plannification'],
            'sous_plannification_id' => $request['sous_plannification_id'],
            'formation_id' => $request['formation_id'],
        ]);
        $message = 'Plannification ajoutée avec succès.';
        return response()->json(['success' => true, 'message' => $message]);
    }

    public function show(Plannification $plannification)
    {
        $sous_plannifications = [];
        foreach ($plannification->sous_plannification() as $sous_plannification) {
            $sous_plannifications[] = $sous_plannification;
        }
        $html = view('dashboard.plannification.sousPlannification', compact('plannification', 'sous_plannifications'));
        return response()->json(['html' => $html]);
    }

    public function edit(Plannification $plannification)
    {

       //
    }

    public function update(Request $request, Plannification $plannification)
    {
      //
    }

    public function destroy($id)
    {
        $plannification = Plannification::find($id);

        if ($plannification) {
            $plannification->delete();
            return response()->json(['success' => true, 'message' => 'Plannification supprimée avec succès.']);
        } else {
            return response()->json(['success' => false, 'error' => 'Plannification introuvable.']);
        }
    }

    public function getPlannification($formation_id)
    {
        $plannifications = Plannification::where('formation_id', $formation_id)->where('is_sous_plannification' , 0)->get();
        if ($plannifications->isEmpty()) {
            return response()->json(['html' => '<tr><td colspan="4">Aucune plannification trouvée pour cette formation.</td></tr>']);
        }

        $html = view('dashboard.plannification.listplannification', compact('plannifications'))->render();
        $html2 = view('dashboard.plannification.listplannificationformationselect', compact('plannifications'))->render();
        return response()->json(['html' => $html, 'html2'=> $html2]);
    }

    public function getFormationInfo($formation_id)
    {
        $formationinfos = Formation::findOrFail($formation_id);
        $plannifications = Plannification::where('formation_id', $formation_id)->where('is_sous_plannification' , 0)->get();
        $html = view('dashboard.plannification.listplannification', compact('plannifications'))->render();
        $html2 = view('dashboard.plannification.listplannificationformationselect', compact('plannifications'))->render();

        return response()->json([
            'html' => $html,
            'html2' => $html2,
            'formationinfos' => $formationinfos,
            'plannifications' => $plannifications
        ]);
    }
}
