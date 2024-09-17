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
        // dd($request->all());
        try {
            // Validation des données
                $request->validate([
                    'nom' => 'required|string|max:255',
                    'date_debut' => 'required|date',
                    'date_fin' => 'required|date|after_or_equal:date_debut',
                    'formation_id' => 'required|exists:formations,id',
                    'sous_plannification_id' => 'nullable|exists:plannifications,id',
                    'is_sous_plannification' => 'nullable|in:0,1',
                ]);


            // Création de la plannification
            Plannification::create([
                'nom' => $request['nom'],
                'date_debut' => $request['date_debut'],
                'date_fin' => $request['date_fin'],
                'is_sous_plannification' => $request['is_sous_plannification'],
                'sous_plannification_id' => $request['sous_plannification_id'],
                'formation_id' => $request['formation_id'],
            ]);

            // Message de succès
            $message = $request->input('is_sous_plannification') == 1
                ? 'Sous-plannification ajoutée avec succès.'
                : 'Plannification ajoutée avec succès.';

            // Récupération des données pour la vue
            $plannifications = Plannification::all(); // Utiliser all() si tu veux tous les enregistrements
            $formations = Formation::where('cloture', 0)
                ->where('isdelete', 0)
                ->get();

            // Notification et redirection
            notify()->success($message, 'Succès');
            return redirect()->route('plannification.index')->with([
                'plannifications' => $plannifications,
                'formations' => $formations
            ]);
        } catch (\Exception $e) {
            // Gestion des exceptions générales
            notify()->error('Une erreur est survenue. Veuillez réessayer.', 'Erreur');
            return redirect()->back()->withInput(); // Redirige vers la page précédente avec les données du formulaire
        }
    }

    public function show($id) {}



    public function sous_plannification($id)
    {
        $plannification = Plannification::find($id);
        // dd($plannification);
        $sous_plannifications = [];
        foreach ($plannification->sous_plannification as $sous_plannification) {
            if ($sous_plannification->sous_plannification_id == $plannification->id) {
                $sous_plannifications[] = [
                    'id' => $sous_plannification->id,
                    'nom' => $sous_plannification->nom,
                    'date_debut' => $sous_plannification->date_debut,
                    'date_fin' => $sous_plannification->date_fin,
                    'formation_id' => $sous_plannification->formation_id,
                ];
            }
        }

        if (empty($sous_plannifications)) {
            // Retourne un message d'erreur s'il n'y a pas de sous-plannifications
            return response()->json([
                'success' => false,
                'message' => 'Aucune sous-plannification disponible pour cette plannification.'
            ]);
        }

        // Si des sous-plannifications sont trouvées, retourne la vue avec les données
        $html = view('dashboard.plannification.sousPlannification', compact('plannification', 'sous_plannifications'))->render();
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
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
