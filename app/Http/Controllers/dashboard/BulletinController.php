<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Bulletins;
use App\Models\Formation;
use App\Models\NoteEtudiant;
use App\Models\Plannification;
use Illuminate\Http\Request;

class BulletinController extends Controller
{
    public function index()
    {
        $bulletins = Bulletins::where('isdelete', false)->get();
        $formations = Formation::where('isdelete', false)->where('cloture', false)->get();
        $periodes = Plannification::where('isdelete', false)->get();
        return view('dashboard.bulletins.index', compact('bulletins','formations','periodes'));
    }

    public function create()
    {
        // Afficher le formulaire de création
        return view('dashboard.bulletins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'formations_id' => 'required|exists:formations,id',
            //'plannifications_id' => 'required|exists:plannifications,id',

        ]);

        $data = [
            'nom' => $request->input('nom'),
            'formations_id' => $request->input('formations_id'),
            //'plannifications_id' => $request->input('plannifications_id'),
            'critere_de_validation_formations_id' => $request->input('critere_de_validation_formations_id') ? true : false,
        ];


        Bulletins::create($data);


        notify()->success('Bulletin Ajouter Avec Succes');
        return redirect()->route('bulletins.index');
    }

    public function show($id)
    {
        $bulletin = Bulletins::findOrFail($id);
        return view('dashboard.bulletins.show', compact('bulletin'));
    }

    public function edit($id)
    {
        $bulletins = Bulletins::where('isdelete', false)->get();
        $formations = Formation::where('isdelete', false)->get();
        $periodes = Plannification::where('isdelete', false)->get();
        $bulletin = Bulletins::findOrFail($id);
        return view('dashboard.bulletins.edit', compact('bulletin','formations','periodes','bulletins'));
    }

    public function update(Request $request, $id)
    {
        $bulletin = Bulletins::findOrFail($id);

        $request->validate([
            'nom' => 'required|string',
            'formations_id' => 'required|exists:formations,id',
           // 'plannifications_id' => 'required|exists:plannifications,id',
        ]);

        $data = [
            'nom' => $request->input('nom'),
            'formations_id' => $request->input('formations_id'),
            //'plannifications_id' => $request->input('plannifications_id'),
            'critere_de_validation_formations_id' => $request->input('critere_de_validation_formations_id') ? true : false,
        ];

        $bulletin->update($data);

        notify('success', 'Bulletin mis à jour avec succès.');
        return redirect()->route('bulletins.index');
    }

    public function destroy($id)
    {
        $notes = NoteEtudiant::where('bulletins_id', $id)->first();
        if ($notes) {
            notify()->error('Ce bulletin ne peut-être supprimer', 'Suppression');
            return redirect()->route('bulletins.index');
        }
        $bulletin = Bulletins::findOrFail($id);
        $bulletin->isdelete = true;
        $bulletin->save();

        notify()->success('Bulletin supprimé avec succes', 'Suppression');
        return redirect()->route('bulletins.index');
    }
}
