<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Comptabilite;
use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\FormationModuleCours;
use App\Models\NoteEtudiant;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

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

    public function etudiant_show(Etudiant $etudiant)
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

        list($details, $reste) = $this->getComptabiliteDetails($etudiant);

        return view('dashboard.etudiant.etudiant_view.show', compact('etudiant', 'formations', 'donneesRegroupes', 'details', 'reste'));
    }


    public function getFormations(Etudiant $etudiant)
    {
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

        return $donneesRegroupes;
    }

    public function getModules(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
        ]);
        $formationId = $request->input('formation_id');

        $formation = Formation::findOrFail($formationId);

        $modules = $formation->modules;

        return response()->json($modules);
    }

    public function getCours(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'module_id' => 'required|exists:modules,id', // Assurez-vous que le nom de la table est correct
        ]);

        $formation_id = $request->input('formation_id');
        $module_id = $request->input('module_id');
        $donnes = FormationModuleCours::where('formation_id', $formation_id)
            ->where('module_id', $module_id)
            ->get();

        $coursIds = $donnes->pluck('cours_id')->toArray();
        $cours = Cours::whereIn('id', $coursIds)->get();

        $html = view('dashboard.etudiant.etudiant_view.listeCours', compact('cours'))->render();
        return Response::json(['html' => $html, 'success' => true]);
    }

    public function listeModule(Request $request)
    {
        $validateData = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'etudiants_id' => 'required|exists:etudiants,id',
        ]);
        $formationId = $request->input('formation_id');
        $etudiantId = $request->input('etudiants_id');

        $formation = Formation::findOrFail($formationId);
        $modules = $formation->modules;
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiantId)
            ->where('formation_id', $formationId)
            ->get();

        foreach ($modules as $module) {
            $module->existe = false;

            foreach ($donnees as $donne) {
                if ($donne->modules_id == $module->id) {
                    $module->existe = true;
                    break;
                }
            }
        }

        $html = view('dashboard.etudiant.etudiant_view.listeModule', compact('modules'))->render();
        return Response::json(['html' => $html, 'success' => true, 'modules' => $modules, 'data' => $donnees]);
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


    public function showNotes(Etudiant $etudiant)
    {
        $donneesRegroupes = $this->getFormations($etudiant);
        $notes = NoteEtudiant::where('etudiants_id', 1)
            ->whereHas('formation_module_cours_personnels', function ($query) {
                $query->where('cours_id', 1)
                    ->where('formation_id', 1)
                    ->where('module_id', 1);
            })->with(['formation_module_cours_personnels' => function ($query) {
                $query->where('cours_id', 1)
                    ->where('formation_id', 1)
                    ->where('module_id', 1);
            }])
            ->with('formation_module_cours_personnels.cours')
            ->with('note__formules')
            ->get();
//        dd($notes);
        return view('dashboard.etudiant.etudiant_view.notes', compact('donneesRegroupes', 'etudiant'));
    }

    public function getNotes(Request $request)
    {
        $validateData = $request->validate([
            'formations_id' => 'required|exists:formations,id',
            'modules_id' => 'required|exists:modules,id',
            'cours_id' => 'required|exists:cours,id',
            'etudiants_id' => 'required|exists:etudiants,id',
        ]);
        $formationsId = $request->input('formations_id');
        $modulesId = $request->input('modules_id');
        $etudiantId = $request->input('etudiants_id');
        $coursId = $request->input('cours_id');

        $notes = NoteEtudiant::where('etudiants_id', $etudiantId)
            ->whereHas('formation_module_cours_personnels', function ($query) use ($modulesId, $coursId, $formationsId) {
                $query->where('cours_id', $coursId)
                    ->where('formation_id', $formationsId)
                    ->where('module_id', $modulesId);
            })->with(['formation_module_cours_personnels' => function ($query) use ($modulesId, $coursId, $formationsId) {
                $query->where('cours_id', $coursId)
                    ->where('formation_id', $formationsId)
                    ->where('module_id', $modulesId);
            }])
            ->with('formation_module_cours_personnels.cours')
            ->with('note__formules')
            ->get();
        $html = view('dashboard.etudiant.etudiant_view.listeNotes', compact('notes'))->render();
        return Response::json(['html' => $html, 'success' => true]);
    }

    public function showComptabilte(Etudiant $etudiant)
    {

        list($details, $reste) = $this->getComptabiliteDetails($etudiant);

        return view('dashboard.etudiant.etudiant_view.comptabiliter', compact('details', 'reste'))->render();
    }

    public function getComptabiliteDetails(Etudiant $etudiant)
    {
        $etudiantId = $etudiant->id;
        $etudiant = Etudiant::with([
            'souscription.formation',
            'souscription.module',
            'comptabilite.detailComptabilite'
        ])->findOrFail($etudiantId);
        $i = 1;
        $details = [];
        $uniquePairs = [];
        $reste = 0;
        foreach ($etudiant->comptabilite as $comptabilite) {
            $souscription = $etudiant->souscription->firstWhere('id', $comptabilite->souscriptions_id);
            $detailComptabilite = $comptabilite->detailComptabilite->first();

            $formation = $souscription->formation->nom ?? 'N/A';
            $module = $souscription->module->nom ?? 'N/A';
            $id = $souscription->module->id ?? 'N/A';
            $pairKey = $formation . '|' . $module;
            $reste += $comptabilite->restant;
            if (isset($uniquePairs[$pairKey])) {
                // Si le couple formation-module existe déjà, met à jour les montants
                $details[$uniquePairs[$pairKey]]['montant_payer'] += $detailComptabilite->payer ?? 0;
                $details[$uniquePairs[$pairKey]]['montant_restant'] = min($details[$uniquePairs[$pairKey]]['montant_restant'], $detailComptabilite->restant ?? 0);
            } else {
                // Sinon, ajoute une nouvelle entrée
                $details[] = [
                    'i' => $i,
                    'id' => $id,
                    'formation' => $formation,
                    'module' => $module,
                    'scolarite' => $comptabilite->montant ?? 'N/A',
                    'montant_payer' => $detailComptabilite->payer ?? 0,
                    'montant_restant' => $detailComptabilite->restant ?? 0
                ];
                // Enregistre l'index du nouveau couple dans le tableau associatif
                $uniquePairs[$pairKey] = array_key_exists($pairKey, $uniquePairs) ? $uniquePairs[$pairKey] : array_search(end($details), $details);
            }

            $i++;

        }


        return [
            $details,
            $reste
        ];
    }
}
