<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\Plannification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PlannificationController extends Controller
{
    public function index()
    {
        $plannifications = Plannification::pluck('date_debut', 'date_fin');
        $formations = Formation::where('cloture', 0)
        ->where('isdelete', 0)
        ->get();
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
            'is_sous_plannification' => $request['is_sous_plannification'] == '' ? false :  $request['is_sous_plannification'],
            'sous_plannification_id' => $request['sous_plannification_id'],
            'formation_id' => $request['formation_id'],
        ]);
        $message = 'Plannification ajoutée avec succès.';
        return response()->json(['success' => true, 'message' => $message]);
    }

    public function show($id)
    {
    }

    public function info(Plannification $plannification)
    {
        $plannification_id = $plannification->id;
        $plannification = Plannification::find($plannification_id);

        $sous_plannifications = [];
        foreach ($plannification->sous_plannification as $sous_plannification) {
            if ($sous_plannification->sous_plannification_id == $plannification->id) {
                $sous_plannifications[] =
                    [
                        'id' => $sous_plannification->id,
                        'nom' => $sous_plannification->nom,
                        'date_debut' => $sous_plannification->date_debut,
                        'date_fin' => $sous_plannification->date_fin,
                        'formation_id' => $sous_plannification->formation_id,

                    ];
            }
        }
        $html = view('dashboard.plannification.sousPlannification', compact('plannification', 'sous_plannifications'))->render();
        return response()->json(['html' => $html]);
    }

    public function edit(Plannification $plannification)
    {

        //
    }

    // public function editing(Request $request)
    // {
    //     if ($request->input('sous_plannification_id' != null)) {
    //         $plannification = Plannification::find($request->input('sous_plannification_id'));
    //         $plannification->update([
    //             'nom' => $request['nom'],
    //             'date_debut' => $request['date_debut'],
    //             'date_fin' => $request['date_fin'],
    //         ]);
    //     } else {
    //         $grandPlannification = Plannification::find($request->input('plannification_id'));
    //         $plannification = Plannification::create([
    //             'nom' => $request['nom'],
    //             'date_debut' => $request['date_debut'],
    //             'date_fin' => $request['date_fin'],
    //             'is_sous_plannification' => 1,
    //             'sous_plannification_id' => $grandPlannification->id,
    //             'formation_id' => $grandPlannification->formation_id,
    //         ]);
    //     }
    //     notify()->success('Plannification Editer Avec Success', 'Succès');

    //     return redirect()->back();
    // }

    public function update(Request $request, Plannification $plannification)
    {
        //
    }

    public function destroy(Request $request)
    {
        $plannification = Plannification::find($request->plannifId);

        try {
            $plannification = Plannification::findOrFail($request->id);
            $plannification->isdelete = true;
            $plannification->save();

            return response()->json(['success' => true, 'message' => 'Plannification supprimée avec succès.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'error' => 'Plannification introuvable.'], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Une erreur s\'est produite.'], 500);
        }
    }

    public function getPlannification(Request $request)
    {
        $formationinfos = Formation::findOrFail($request->formation_id);
        $plannifications = Plannification::where('formation_id', $request->formation_id)
            ->where('isdelete', 0)
            ->where('is_sous_plannification', 0)
            ->get(); // Sélectionne uniquement les colonnes date_debut et date_fin

        if ($plannifications->isEmpty()) {
            return response()->json(['message' => 'Aucune plannification trouvée pour cette formation.']);
        }
        $html = view('dashboard.plannification.listplannification', compact('plannifications'))->render();
        $html2 = view('dashboard.plannification.listplannificationformationselect', compact('plannifications'))->render();

        return response()->json([
            'success' => true,
            'html' => $html,
            'html2' => $html2,
            'formationinfos' => $formationinfos,
            'plannifications' => $plannifications
        ]);
    }



    public function getFormationInfo($formation_id)
    {
        $formationinfos = Formation::findOrFail($formation_id);
        $plannifications = Plannification::where('formation_id', $formation_id)
        ->where('isdelete', 0)
        ->where('is_sous_plannification', 0)->get();
        $html = view('dashboard.plannification.listplannification', compact('plannifications'))->render();
        $html2 = view('dashboard.plannification.listplannificationformationselect', compact('plannifications'))->render();

        return response()->json([
            'html' => $html,
            'html2' => $html2,
            'formationinfos' => $formationinfos,
            'plannifications' => $plannifications
        ]);
    }

    public function getPlannificationPdf(Request $request)
    { 
        $formation = Formation::find($request->formation);

        $plannifications = Plannification::where('formation_id', $request->formation)
        ->where('isdelete', 0)
        ->where('is_sous_plannification', 0)
        ->orderBy('date_debut', 'asc') // Tri par date de début en ordre croissant
        ->get();

        $pdf = PDF::loadView('pdf.plannification', compact('plannifications', 'formation'))->setPaper('A4');

        return $pdf->download('plannification.pdf');
    }
}
