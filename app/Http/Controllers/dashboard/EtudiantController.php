<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Souscription;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{

    public function index()
    {
        $etudiants = Etudiant::orderBy('id', 'desc')->get();
        return view('dashboard.etudiant.index', compact('etudiants'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|in:M,F',
            'email' => 'required|string|email|max:255|unique:etudiants',
            'telephone' => 'required|string|max:20',
            'niveau_etude' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation du fichier photo
        ]);

        // Gestion du téléchargement du fichier photo
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $nom_fichier = time() . '_' . $photo->getClientOriginalName();
            $chemin = $photo->storeAs('public/images', $nom_fichier); // Stockage du fichier dans le dossier public/images
            $validatedData['photo'] = $nom_fichier; // Enregistrement du nom du fichier dans la base de données
        }

        // Création de l'étudiant avec les données validées
        Etudiant::create($validatedData);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant ajouté avec succès.');
    }


    public function show(Etudiant $etudiant)
    {
        $formations = Formation::all();
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiant->id)
            ->orderByDesc('id')
            ->get();

        $donneesRegroupes = [];

        foreach ($donnees as $donnee) {
            $formationId = $donnee['formation_id'];
            if (!isset($donneesRegroupes[$formationId])) {
                $donneesRegroupes[$formationId] = [];
            }
            $donneesRegroupes[$formationId][] = $donnee;
        }


        return view('dashboard.etudiant.show', compact('etudiant', 'formations', 'donneesRegroupes'));
    }


    public function edit(Etudiant $etudiant)
    {
        return view('dashboard.etudiant.edit', compact('etudiant'));
    }


    public function update(Request $request, Etudiant $etudiant)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|in:M,F',
            'email' => 'required|string|email|max:255|unique:etudiants,email,' . $etudiant->id,
            'pays' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'niveau_etude' => 'required|string|max:255',
        ]);

        $etudiant->update($validatedData);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour avec succès.');
    }


    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé avec succès.');
    }


}
