<?php

// app/Http/Controllers/ReductionController1.php
namespace App\Http\Controllers;

use App\Models\Reduction;
use Illuminate\Http\Request;

class ReductionController1 extends Controller
  {
    public function index()
    {
        $reductions = Reduction::active()->paginate(10); // Paginer les réductions
        return view('reductions.index', compact('reductions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000', // Validation pour description
        ]);

        Reduction::create($request->only('name', 'percentage', 'description'));

        return redirect()->route('reductions.index')->with('success', 'Réduction ajoutée avec succès.');
    }

    public function edit(Reduction $reduction)
    {
        $reductions = Reduction::active()->paginate(10); // Paginer les réductions
        return view('reductions.edit', compact('reduction', 'reductions'));
    }

    public function update(Request $request, Reduction $reduction)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000', // Validation pour description
        ]);

        $reduction->update($request->only('name', 'percentage', 'description'));

        return redirect()->route('reductions.index')->with('success', 'Réduction mise à jour avec succès.');
    }

    public function destroy(Reduction $reduction)
    {
        $reduction->update(['is_deleted' => true]);

        return redirect()->route('reductions.index')->with('success', 'Réduction supprimée avec succès.');
    }
}

