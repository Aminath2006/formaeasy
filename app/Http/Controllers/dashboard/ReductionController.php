<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Reduction;
use Illuminate\Http\Request;

class ReductionController extends Controller
{
    public function index()
    {
        $reductions = Reduction::paginate(10);
        return view('dashboard.reductions.index', compact('reductions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'pourcentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            // autres validations si nécessaire
        ]);

        //dd($request);

        Reduction::create($request->all());
        notify()->success('Réduction ajoutée avec succès', 'Succès');

        return redirect()->route('reductions.index');
    }

    public function edit(Reduction $reduction)
    {
        $reductions = Reduction::paginate(10); // Paginer les réductions
        return view('dashboard.reductions.edit', compact('reduction', 'reductions'));
    }

    public function show()
    {
        return view('dashboard.salle.show');
    }


    public function update(Request $request, Reduction $reduction)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'pourcentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            // autres validations si nécessaire
        ]);

        $reduction->update($request->only('nom','pourcentage','description', 'start_date', 'end_date'));

        notify()->success('Réduction mise à jour avec succès.', 'Succès');

        return redirect()->route('reductions.index');
    }

    public function destroy(Reduction $reduction)
    {
        if($reduction->is_deleted)
        {
            $reduction->update(['is_deleted' => false]);
            notify()->success('réduction désactivée avec succès.', 'Succès');
        }
        else{
            $reduction->update(['is_deleted' => true]);
            notify()->success('réduction activée avec succès.', 'Succès');
        }


        return redirect()->route('reductions.index');
    }
    public function getActiveReductions()
    {
        // Récupère les réductions actives
        $reductions = Reduction::where('is_deleted', false)->get();

        // Retourne les réductions en format JSON
        return response()->json($reductions);
    }

    public function listeReduction()
    {
        // Récupère les réductions actives
        $reductions = Reduction::where('is_deleted', false)->get();

        // Retourne les réductions en format JSON
        return response()->json($reductions);
    }

}
