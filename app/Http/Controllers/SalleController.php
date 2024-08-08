<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::all();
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
        $salles = Salle::all();
        return view('dashboard.salle.edit', compact('salle', 'salles'));
    }

    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'nullable|string',
        ]);

        $salle->update($request->all());

                notify()->success('salle mise à jour avec succès.', 'Succès');

        return redirect()->route('salle.index');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        notify()->warning('salle supprimée avec succès.', 'Succès');

        return redirect()->route('salle.index');
    }
}
