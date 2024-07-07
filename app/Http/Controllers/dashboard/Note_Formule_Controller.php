<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Note_Formule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Note_Formule_Controller extends Controller
{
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
            'name' => 'required|string|max:255',
            'formule' => 'nullable|string',
        ]);

        $validatedData['slug'] = trim($request->name);

        Note_Formule::create($validatedData);

        return redirect()->route('notes.index')->with('success', 'Note created successfully.');
    }

    public function getNote(){
        $notes = Note_Formule::all();
        $html = view('dashboard.note_formule.list_note_formule', compact('notes'))->render();
        if ($notes->isEmpty()) {
            return response()->json(['success' => false ,'message' => 'Aucune note n\'est disponible.']);
        } else {
            return response()->json(['success' => true ,'html' => $html]);
        }
    }

    public function edit(Note_Formule $note)
    {
        // return view('dashboard.note_formule.edit', compact('note'));
    }
    public function show(Note_Formule $note) {
        return view('dashboard.note_formule.show', compact('note'));
    }

    public function update(Request $request, Note_Formule $note)
    {
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'slug' => 'required|string|max:255',
        //     'formule' => 'nullable|string',
        // ]);

        // $note->update($request->all());

        // return redirect()->route('notes.index')->with('success', 'Note updated successfully.');
    }

    public function destroy(Note_Formule $note)
    {
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }


}
