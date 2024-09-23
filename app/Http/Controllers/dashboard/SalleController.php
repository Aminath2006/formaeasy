<?php

namespace App\Http\Controllers\dashboard;

use App\Models\EmploiDuTemps;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::where('isdelete', false)->get();
        return view('dashboard.salle.index', compact('salles'));
    }

    public function create()
    {

    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $salles = Salle::where('isdelete', false)->get();
        foreach ($salles as $salle) {
            if ($salle->nom == $request['nom']) {
                notify()->error('une salle du même nom existe déja');
                return redirect()->route('salle.index');
            }
        }
        Salle::create($request->all());
        notify()->success('salle ajoutée avec succès.', 'Succès');

        return redirect()->route('salle.index');
    }

    public function show(Salle $salle)
    {
        return view('dashboard.salle.show', compact('salle'));
    }

    public function edit(Salle $salle)
    {
        $salles = Salle::where('isdelete', false)->get();
        return view('dashboard.salle.edit', compact('salle', 'salles'));
    }

    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'nullable|string',
        ]);

        $salles = Salle::where('isdelete', false)->get();
        foreach ($salles as $sall) {
            // Correction de l'opérateur d'assignation (=) en opérateur de comparaison (==)
            if ($salle->nom == $request['nom'] && $sall->id == $salle->id) {
                notify()->error('Une salle du même nom existe déjà');
                return redirect()->route('salle.index');
            }
        }

        $emploie_du_temps = EmploiDuTemps::all();
        foreach ($emploie_du_temps as $emploie_du_temp) {
            foreach ($emploie_du_temp->details as $detail) {
                if ($detail->salle_id == $salle->id) {
                    notify()->warning('Cette Salle ne peut être mis à jour, car elle est associée à un emploi du temps', 'Attention');
                    return redirect()->route('salle.index');
                }
            }
        }

        $salle->update($request->all());

        notify()->success('salle mise à jour avec succès.', 'Succès');

        return redirect()->route('salle.index');
    }

    public function destroy(Salle $salle)
    {
        $emploie_du_temps = EmploiDuTemps::all();
        foreach ($emploie_du_temps as $emploie_du_temp) {
            foreach ($emploie_du_temp->details as $detail) {
                if ($detail->salle_id == $salle->id) {
                    notify()->warning('Cette Salle ne peut être supprimer, car elle est associée à un emploi du temps', 'Attention');
                    return redirect()->route('salle.index');
                }
            }
        }
        $salle->isdelete = true;
        $salle->save();
        notify()->error('Salle supprimée avec succès.', 'Succès');
        return redirect()->route('salle.index');

    }
}
