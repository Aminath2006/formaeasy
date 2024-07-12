<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Module;
use App\Models\Note_Formule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NoteEtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::all();
        $note_types = Note_Formule::whereNull('formule')->get();

        return view('dashboard.noteetudiant.index', compact('modules', 'note_types'));
    }

  // $enteteTableau = view('dashboard.noteetudiant.entete_tableau', compact('noteFormules'))->render();

    /**
     * Show the form for creating a new resource.
     */
    public function list()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
