<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategorieController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom.*' => 'required|string|max:255',
        ], [
            'nom.*.required' => 'Le nom de la categorie est obligatoire.',
        ]);

        foreach ($validatedData['nom'] as $nom) {
            Categorie::create([
                'nom' => $nom,
            ]);
        }
        notify()->success('Categorie(s) ajoutées avec succès.', 'Succès');

        return redirect()->back();
    }
}
