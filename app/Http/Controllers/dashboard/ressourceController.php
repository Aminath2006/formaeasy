<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\Ressource;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ressourceController extends Controller
{
    public function index()
    {
        $ressources = Ressource::with('formation')->get();
        $formations = Formation::all();
        return view('dashboard.ressources.index', compact('ressources', 'formations'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'required|string',
            'prix' => 'required|numeric',
            'type' => 'required|in:financier,materiel',
            'formation_id' => 'required|exists:formations,id'
        ]);

        Ressource::create($request->all());
        notify()->success('Ressource ajoutée avec succès.', 'Succès');

        return redirect()->route('ressources.index');
    }

    public function show(Ressource $ressource)
    {
        return view('dashboard.ressources.show', compact('ressource'));
    }

    public function edit(Ressource $ressource)
    {
        $formations = Formation::all();
        return view('dashboard.ressources.edit', compact('ressource', 'formations'));
    }

    public function update(Request $request, Ressource $ressource)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'Description' => 'required|string',
            'prix' => 'required|numeric',
            'type' => 'required|in:financier,materiel',
            'formation_id' => 'required|exists:formations,id'
        ]);

        $ressource->update($request->all());
        notify()->success('Ressource mise à jour avec succès.', 'Succès');

        return redirect()->route('ressources.index');
    }

    public function destroy(Ressource $ressource)
    {
        $ressource->delete();
        notify()->success('Ressource supprimée avec succès.', 'Succès');

        return redirect()->route('ressources.index');
    }

    public function get_ressources (Request $request) {

        $validation = $this->validate($request, [
            'type' => 'required',
            'formationId' => 'required|exists:formations,id',
        ]);

        $ressources = Ressource::query()
            ->where('formation_id', $validation['formationId'])
            ->where('type', $validation['type'])
            ->get();

            $html = view('dashboard.formation.listressource', compact('ressources'))->render();

            return response()->json(['html' => $html]);
    }

    public function ressourceJournalier () {
        return view('dashboard.ressources.ressourceJournalier');
    }

    public function getRessourceJournalier (Request $request) {
        $validation = $this->validate($request, [
            'type_ressource' => 'required',
        ]);
        $date = date('Y-m-d');

        $ressources = Ressource::query()
            ->where('type', $validation['type_ressource'])
            ->whereDate('created_at', $date)
            ->get();
        $sommeTotal = $ressources->sum('prix');
        $html = view('dashboard.ressources.listressourceJournalier', compact('ressources'))->render();
        return response()->json(['html' => $html, 'sommeTotal' => $sommeTotal]);
    }
 }
