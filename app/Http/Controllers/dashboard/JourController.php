<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Jours;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jours = Jours::all();

        return view('dashboard.jours.index', compact('jours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'jours_id' => 'required|exists:jours,id',
        ]);

        $jour = Jours::findOrFail($request->jours_id);


        if ($request->type == 'ouvrir') {
            if ($jour->ouvrable == 0) {
                $jour->ouvrable = true;
            }
            $jour->ouvert = Carbon::parse($request->ouvert)->format('H:i');
            $jour->fermer = Carbon::parse($request->ouvert)->format('H:i');
        } else {
            $jour->ouvrable = false;
        }
        $jour->save();
        notify()->success('Jours Modifier', 'Succès', );

        return redirect()->back();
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
