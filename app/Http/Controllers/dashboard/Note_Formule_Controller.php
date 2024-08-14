<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Note_Formule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Note_Formule_Controller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ajouter-note');
    }

    public function index()
    {
        $notes = Note_Formule::all();
        return view('dashboard.note_formule.index', compact('notes'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:notes__formules,name',
            'formule' => 'nullable|string',
        ]);

        $validatedData['slug'] = trim($request->name);

        Note_Formule::create($validatedData);
        notify()->success('Note created successfully.', 'Succès');

        return redirect()->route('notes.index');
    }

    public function getNote(Request $request)
    {
        $request->validate([
            'note_id' => 'required|exists:note__formules,id',
        ]);

        $note = Note_Formule::find($request->note_id);
        $notes = Note_Formule::all();
        $html = view('dashboard.note_formule.list_note_formule', compact('notes', 'note'))->render();
        if ($notes->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Aucune note n\'est disponible.']);
        } else {
            return response()->json(['success' => true, 'html' => $html]);
        }
    }

    public function edit(Note_Formule $note)
    {
        // return view('dashboard.note_formule.edit', compact('note'));
    }

    public function show(Note_Formule $note)
    {
        return view('dashboard.note_formule.show', compact('note'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:note__formules,id',
            'formule' => 'nullable|string',
        ]);
        $note = Note_Formule::find($request->id);
        $note->update($request->all());

        notify()->success('Formule note updated successfully.', 'Succès');

        return redirect()->route('notes.index');
    }

    public function destroy(Note_Formule $note)
    {
        $note->delete();
        notify()->success('Formule note deleted successfully.', 'Succès');

        return redirect()->route('notes.index');
    }

    public function testeFormule()
    {
        $formule = "(note1 + note2) / 2";

        preg_match_all('/[a-zA-Z_][a-zA-Z0-9_]*/', $formule, $matches);
        $nomsVariables = array_unique($matches[0]);

        return view('dashboard.note_formule.testeFormule', compact('nomsVariables'));
    }

    // public function calculerFormule(Request $request)
    // {

    //     $formule = "(note1 + note2) / 2";
    //     $valeurs = [];
    //     foreach ($request->all() as $nom => $valeur) {
    //         if (preg_match('/^note[0-9]+$/', $nom)) {
    //             $valeurs[$nom] = $valeur;
    //         }
    //     }
    //     foreach ($valeurs as $nom => $valeur) {
    //         $formule = str_replace($nom, $valeur, $formule);
    //     }
    //     $resultat = null;
    //     eval("\$resultat = $formule;");

    //     notify()->success($resultat, 'Succès');

    //     return redirect()->route('teste-formule-note');
    // }
}
