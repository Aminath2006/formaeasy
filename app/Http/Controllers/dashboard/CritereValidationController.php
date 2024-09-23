<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Critere_de_validation_formations;
use App\Models\Formation;
use Illuminate\Http\Request;

class CritereValidationController extends Controller
{
    public function index()
    {
        $formations = Formation::where('cloture', 0)->where('isdelete', 0)->get();
        $critereDeValidationFormations = Critere_de_validation_formations::with('formations')->where('isdelete', 0)->get();
        return view('dashboard.critere-de-validation-formations.index', compact('critereDeValidationFormations', 'formations'));
    }

    public function create()
    {
        $formations = Formation::where('cloture', 0)->get();
        return view('dashboard.critere-de-validation-formations.create', compact('formations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'formations_id' => 'required|exists:formations,id',
            'moyenne' => 'required|integer',
            'formaule' => 'required|string',
        ]);

        Critere_de_validation_formations::create([
            'formations_id' => $request->formations_id,
            'moyenne' => $request->moyenne,
            'formaule' => $request->formaule,
        ]);

        notify()->success('Critère de validation créé avec succès.', 'success');
        return redirect()->route('critere-de-validation-formations.index');
    }

    public function show($id)
    {
        $critereDeValidationFormation = Critere_de_validation_formations::with('formations')->findOrFail($id);
        return view('dashboard.critere-de-validation-formations.show', compact('critereDeValidationFormation'));
    }

    public function edit($id)
    {
        $critereDeValidationFormation = Critere_de_validation_formations::findOrFail($id);
        $formations = Formation::where('cloture', 0)->where('isdelete', 0)->get();
        $critereDeValidationFormations = Critere_de_validation_formations::with('formations')->where('isdelete', 0)->get();
        return view('dashboard.critere-de-validation-formations.edit', compact('critereDeValidationFormation', 'formations', 'critereDeValidationFormations'));
    }

    public function update(Request $request, $id)
    {
        // Validation des données
        $request->validate([
            'formations_id' => 'required|exists:formations,id',
            'moyenne' => 'required|integer',
        ]);

        // Récupération du critère de validation à mettre à jour
        $critereDeValidationFormation = Critere_de_validation_formations::findOrFail($id);

        // Mise à jour des données
        $critereDeValidationFormation->update([
            'formations_id' => $request->formations_id,
            'moyenne' => $request->moyenne,
        ]);

        // Notification de succès
        notify()->success('Critère de validation mis à jour avec succès.', 'success');

        // Redirection après mise à jour
        return redirect()->route('critere-de-validation-formations.index');
    }


    public function destroy($id)
    {
        $critereDeValidationFormation = Critere_de_validation_formations::findOrFail($id);
        $critereDeValidationFormation->isdelete = true;
        $critereDeValidationFormation->save();

        notify()->success('Critère de validation supprimé avec succès.', 'success');

        return redirect()->route('critere-de-validation-formations.index');
    }

}
