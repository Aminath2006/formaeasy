<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\NoteEtudiant;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\FormationModuleCours;
use Illuminate\Support\Facades\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EtudiantController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ajouter-etudiant')->only(['create', 'store', 'index', 'show']);
        $this->middleware('permission:modifier-etudiant')->only(['edit', 'update', 'show']);
    }

    public function index()
    {
        $q = request('search');
        $sort = request('sort');
        $reset = request('reset');
        $print = request('print');

        $query = Etudiant::orderBy('id', 'desc')->with(['formation_module.formation', 'formation_module.module']);
        $formation_modules = FormationModule::all();

        if ($q) {
            $query->where('nom', 'LIKE', '%' . $q . '%');
        }

        if ($reset) {
            return redirect()->route('etudiants.index');
        }

        if ($print) {
            $etudiants = $query->get();
            $pdf = PDF::loadView('pdf.etudiantsList', compact('etudiants', 'q'))->setPaper('A4');
            return $pdf->download('ListeEtudiant.pdf');
        }

        $etudiants = $query->paginate(2);

        return view('dashboard.etudiant.index', compact('etudiants', 'q', 'formation_modules'));
    }


    public function create()
    {
        return  view('dashboard.etudiant.add');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|in:M,F',
            'telephone' => 'required|string|max:20',
            'niveau_etude' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation du fichier photo
        ]);
        // Génération du numéro matricule
        $date = now()->format('Ymd'); // Format YYYYMMDD
        $uid = random_int(0, 999); // Génération d'un identifiant unique avec 3 chiffres
        $matricule = $date . str_pad($uid, 3, '0', STR_PAD_LEFT);
        $validatedData['numero_matricule'] = $matricule;

        // Gestion du téléchargement du fichier photo
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $nom_fichier = time() . '_' . $photo->getClientOriginalName();
            $chemin = $photo->storeAs('public/images', $nom_fichier); // Stockage du fichier dans le dossier public/images
            $validatedData['photo'] = $nom_fichier; // Enregistrement du nom du fichier dans la base de données
        }

        // Création de l'étudiant avec les données validées
        Etudiant::create($validatedData);

        notify()->success('Étudiant ajouté avec succès', 'Succès');

        return redirect()->route('etudiants.index');
    }

    public function getBadgeEtudiants(Etudiant $etudiant)
    {
        $etudiant_user = Etudiant::with('user')->where('id', $etudiant->id)->first();
        $info = "Nom: {$etudiant_user->nom}\nPrénom: {$etudiant_user->prenom}\nSexe: {$etudiant_user->sexe}\nEmail: {$etudiant_user->user->email}\nTéléphone: {$etudiant_user->telephone}\nNiveau d'étude: {$etudiant_user->niveau_etude}\nPays: {$etudiant_user->pays}";
        $qrcode = QrCode::size(200)->generate($info);
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiant->id)
            ->with('formation_module.formation')
            ->with('formation_module.module')
            ->get();
        $fm = [];
        foreach ($donnees as $donne) {
            $fm[] = [
                'fmod' => $donne->formation_module->formation->nom . ' | ' . $donne->formation_module->module->nom,
            ];
        }
        // Générer le QR code avec les informations de l'étudiant
        $pdf = Pdf::loadView('pdf.badge', compact('info', 'user', 'fm', 'qrcode'));

        // Téléchargement du PDF
        return $pdf->download('badge.pdf');
    }

    public function show(Etudiant $etudiant)
    {
        $formations = Formation::all();
        $donneesRegroupes = $this->getFormations($etudiant);
        return view('dashboard.etudiant.show', compact('etudiant', 'formations', 'donneesRegroupes'));
    }

    public function getFormations(Etudiant $etudiant)
    {
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiant->id)
            ->with('formation_module.formation')
            ->with('formation_module.module')
            ->orderByDesc('id')
            ->get();

        $donneesRegroupes = [];
        foreach ($donnees as $donnee) {
            $formationId = $donnee->formation_module->formation->id; // Access the formation id through the relationship
            if (!isset($donneesRegroupes[$formationId])) {
                $donneesRegroupes[$formationId] = [];
            }
            $donneesRegroupes[$formationId][] = $donnee;
        }
        return $donneesRegroupes;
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

    public function filter_by_fm(Request $request)
    {
        $formation_module_id  = $request['fm_id'];
        $etudiants = Etudiant::whereHas('souscription', function ($query) use ($formation_module_id) {
            $query->where('souscriptions.formation_module_id', $formation_module_id);
        })->paginate(2);
        $html = view('dashboard.etudiant.listEtudiants', compact('etudiants'))->render();

        return response()->json(['html' => $html, 'success' => true]);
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
        $donnes = FormationModuleCours::all();
        $cours = [];

        foreach ($donnes as $donne) {
            if ($donne->formation_module->formation->id == $formation_id && $donne->formation_module->module->id == $module_id) {
                $cours[] = $donne->cours;
            }
        }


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
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiantId)
            ->with('formation_module.formation')
            ->get();
        $modules = [];
        foreach ($donnees as $donnee) {
            if ($donnee->formation_module->formation->id == $formationId) {
                $modules[] = $donnee->formation_module->module;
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
            'pays' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'niveau_etude' => 'required|string|max:255',
        ]);

        $etudiant->update($validatedData);
        notify()->success('Étudiant mis à jour avec succès', 'Succès');

        return redirect()->route('etudiants.index');
    }


    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();
        notify()->warning('Etudiant Supprimer', 'Suppression');

        return redirect()->route('etudiants.index');
    }


    public function Notes(Etudiant $etudiant)
    {
        $donneesRegroupes = $this->getFormations($etudiant);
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

        $notesetudiants = NoteEtudiant::where('etudiants_id', $etudiantId)
            ->with(['formation_module_cours' => function ($query) use ($modulesId, $coursId, $formationsId) {
                $query->where('cours_id', $coursId);
            }])
            ->with('formation_module_cours.cours')
            ->with('formation_module_cours.formation_module.formation')
            ->with('formation_module_cours.formation_module.module')
            ->with('note__formules')
            ->get();
        $notes = [];
        foreach ($notesetudiants as $note) {
            if ($note->formation_module_cours->formation_module->formation->id == $formationsId && $note->formation_module_cours->formation_module->module->id == $modulesId && $note->formation_module_cours->cours->id == $coursId) {
                $notes[] = $note;
            }
        }
        $html = view('dashboard.etudiant.etudiant_view.listeNotes', compact('notes'))->render();
        return Response::json(['html' => $html, 'success' => true, 'notes' => $notes]);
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
            'souscription.formation_module.formation',
            'souscription.formation_module.module',
            'comptabilite.detailComptabilite'
        ])->findOrFail($etudiantId);
        $i = 1;
        $details = [];
        $uniquePairs = [];
        $reste = 0;
        foreach ($etudiant->comptabilite as $comptabilite) {
            $souscription = $etudiant->souscription->firstWhere('id', $comptabilite->souscriptions_id);
            $detailComptabilite = $comptabilite->detailComptabilite->first();

            $formation = $souscription->formation_module->formation->nom ?? 'N/A';
            $module = $souscription->formation_module->module->nom ?? 'N/A';
            $id = $souscription->formation_module->module->id ?? 'N/A';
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
