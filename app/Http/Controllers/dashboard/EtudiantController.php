<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Etudiant;
use App\Models\Customize;
use App\Models\Formation;
use App\Models\NoteEtudiant;
use App\Models\Souscription;
use Illuminate\Http\Request;
use App\Models\FormationModule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\FormationModuleCours;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EtudiantController extends Controller
{

    public function index(Request $request)
    {
        //dd($request->input('formation-module-select'));

        $query = Etudiant::where('isdelete', 0)
            ->with([
                'formation_module' => function ($query) {
                    $query->whereHas('formation', function ($query) {
                        $query->where('cloture', 0);
                    });
                },
                'formation_module.module'
            ])
            ->orderBy('id', 'desc');

        // Réinitialisation de la recherche
        if (isset($_GET['reset'])) {
            return redirect()->route('etudiants.index');
        }


        if (isset($_GET['filtre'])) {

            $formation_module_id = $request->input('formation-module-select');
            if ($formation_module_id !== null) {

                $query->whereHas('souscription', function ($query) use ($formation_module_id) {
                    $query->where('formation_module_id', $formation_module_id);
                });
            }
            if ($request->input('search')) {
                $searchTerm = $request->input('search');
                $query->where(function ($query) use ($searchTerm) {
                    $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Génération du PDF
        if (isset($_GET['print'])) {
            $formation_module_id = $request->input('formation-module-select');
            if ($formation_module_id !== null) {

                $query->whereHas('souscription', function ($query) use ($formation_module_id) {
                    $query->where('formation_module_id', $formation_module_id);
                });
            }
            if ($request->input('search')) {
                $searchTerm = $request->input('search');
                $query->where(function ($query) use ($searchTerm) {
                    $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $searchTerm . '%');
                });
            }
            $etudiants = $query->get();
            $pdf = PDF::loadView('pdf.etudiantsList', compact('etudiants'))->setPaper('A4');
            return $pdf->download('ListeEtudiant.pdf');
        }


        // Récupération des étudiants avec pagination
        $etudiants = $query->paginate(12);

        // Récupération des modules de formation
        $formation_modules = FormationModule::where('cloture', 0)
            ->where('isdelete', 0)
            ->get();

        return view('dashboard.etudiant.index', compact('etudiants', 'formation_modules'));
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
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validation du fichier photo
        ], [
            'nom.required' => 'Le nom est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'prenom.required' => 'Le prénom est requis.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

            'sexe.required' => 'Le sexe est requis.',
            'sexe.string' => 'Le sexe doit être une chaîne de caractères.',
            'sexe.in' => 'Le sexe doit être soit M (Masculin) ou F (Féminin).',

            'telephone.required' => 'Le numéro de téléphone est requis.',
            'telephone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'telephone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',

            'niveau_etude.required' => 'Le niveau d\'étude est requis.',
            'niveau_etude.string' => 'Le niveau d\'étude doit être une chaîne de caractères.',
            'niveau_etude.max' => 'Le niveau d\'étude ne peut pas dépasser 255 caractères.',

            'pays.required' => 'Le pays est requis.',
            'pays.string' => 'Le pays doit être une chaîne de caractères.',
            'pays.max' => 'Le pays ne peut pas dépasser 255 caractères.',

            'photo.required' => 'La photo est requise.',
            'photo.image' => 'Le fichier téléchargé doit être une image.',
            'photo.mimes' => 'La photo doit être au format jpeg, png, jpg, ou gif.',
            'photo.max' => 'La photo ne peut pas dépasser 2 Mo.',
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
            $chemin = $photo->storeAs('public/etudiants', $nom_fichier); // Stockage du fichier dans le dossier public/etudiants
            $validatedData['photo'] = $nom_fichier; // Enregistrement du nom du fichier dans la base de données
        }

        // Création de l'étudiant avec les données validées
        Etudiant::create($validatedData);

        notify()->success('Étudiant inscrit avec succès', 'Succès');

        return redirect()->back();
    }

    public function getBadgeEtudiants($etudiant)
    {
        // Récupérer les informations de l'étudiant avec les informations utilisateur associées
        $etudiant_user = Etudiant::with('user')->where('id', $etudiant)->first();

        // Vérifier si l'étudiant existe
        if (!$etudiant_user) {
            return redirect()->back()->with('error', 'Étudiant non trouvé');
        }

        // Informations pour le QR code
        $info = "Nom: {$etudiant_user->nom}\nPrénom: {$etudiant_user->prenom}\nSexe: {$etudiant_user->sexe}\nEmail: {$etudiant_user->user->email}\nTéléphone: {$etudiant_user->telephone}\nNiveau d'étude: {$etudiant_user->niveau_etude}\nPays: {$etudiant_user->pays}";

        // Génération du QR code au format PNG
        $qrcode = '<img src="data:image/png;base64,' . base64_encode(QrCode::format('png')->size(150)->generate($info)) . '" alt="QR Code">';

        $appName = Customize::all()->last();
        $appName = $appName->appName;

        // Récupération des données de souscription liées aux modules de formation
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiant_user->id)
            ->with('formation_module.formation')
            ->with('formation_module.module')
            ->get();

        // Préparer les données pour la vue PDF
        $fm = [];
        foreach ($donnees as $donne) {
            if ($donne->formation_module->formation->cloture === 0) {
                $fm[] = [
                    'fmod' => $donne->formation_module->formation->nom . ' | ' . $donne->formation_module->module->nom,
                ];
            }
        }


        // Générer le PDF avec la vue et le QR code
        $pdf = Pdf::loadView('pdf.badge', [
            'info' => $info,
            'etudiant_user' => $etudiant_user,
            'fm' => $fm,
            'appName' => $appName,
            'qrcode' => $qrcode,
        ]);

        // Télécharger le PDF
        return $pdf->download('badge.pdf');
    }


    public function show(Etudiant $etudiant)
    {
        // Récupérer les formations non clôturées
        $formations = Formation::where('cloture', 0)
            ->where('isdelete', 0)
            ->get();

        // Obtenir les données regroupées par formation
        $donneesRegroupes = $this->getFormations($etudiant);

        // Retourner la vue avec les données
        return view('dashboard.etudiant.show', compact('etudiant', 'formations', 'donneesRegroupes'));
    }

    public function getFormations(Etudiant $etudiant)
    {
        // Récupérer les souscriptions de l'étudiant avec les relations nécessaires
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiant->id)
            ->with(['formation_module.formation', 'formation_module.module'])
            ->orderByDesc('id')
            ->get();

        // Initialiser le tableau pour regrouper les données par formation
        $donneesRegroupes = [];

        // Parcourir chaque souscription
        foreach ($donnees as $donnee) {
            // Accéder à l'ID de la formation via la relation formation_module
            $formationId = $donnee->formation_module->formation->id;

            // Vérifier si la formation a déjà été ajoutée au tableau regroupé
            if (!isset($donneesRegroupes[$formationId])) {
                // Si non, initialiser le tableau pour cette formation
                $donneesRegroupes[$formationId] = [];
            }

            // Ajouter la souscription au tableau de la formation correspondante
            $donneesRegroupes[$formationId][] = $donnee;
        }

        // Retourner les données regroupées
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
        $etudiants = [];
        $formation_module_id = $request->input('fm_id');
        $allEtudiants = Etudiant::where('isdelete', false)->get();
        foreach ($allEtudiants as $etudiant) {
            $query = Souscription::where('etudiants_id', $etudiant->id);
            if ($formation_module_id !== null) {
                $query->where('formation_module_id', $formation_module_id)
                    ->with(['formation_module.formation', 'formation_module.module']);
            }
            $souscription = $query->get();

            if (sizeof($souscription) > 0) {
                $etudiants[] = [
                    'etudiant' => $etudiant,
                    'souscription' => $souscription
                ];
            }
        }
        $html = view('dashboard.etudiant.listEtudiants', compact('etudiants'))->render();

        return response()->json(['html' => $html, 'success' => true,]);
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
            'photo' => 'image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nom.required' => 'Le nom est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'prenom.required' => 'Le prénom est requis.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

            'sexe.required' => 'Le sexe est requis.',
            'sexe.string' => 'Le sexe doit être une chaîne de caractères.',
            'sexe.in' => 'Le sexe doit être soit M (Masculin) ou F (Féminin).',

            'telephone.required' => 'Le numéro de téléphone est requis.',
            'telephone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'telephone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',

            'niveau_etude.required' => 'Le niveau d\'étude est requis.',
            'niveau_etude.string' => 'Le niveau d\'étude doit être une chaîne de caractères.',
            'niveau_etude.max' => 'Le niveau d\'étude ne peut pas dépasser 255 caractères.',

            'pays.required' => 'Le pays est requis.',
            'pays.string' => 'Le pays doit être une chaîne de caractères.',
            'pays.max' => 'Le pays ne peut pas dépasser 255 caractères.',

            'photo.image' => 'Le fichier téléchargé doit être une image.',
            'photo.mimes' => 'La photo doit être au format jpeg, png, jpg, ou gif.',
            'photo.max' => 'La photo ne peut pas dépasser 2 Mo.',
        ]);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $nom_fichier = time() . '_' . $photo->getClientOriginalName();
            $chemin = $photo->storeAs('public/etudiants', $nom_fichier); // Stockage du fichier dans le dossier public/etudiants
            $validatedData['photo'] = $nom_fichier; // Enregistrement du nom du fichier dans la base de données
        }

        $etudiant->update($validatedData);
        notify()->success('Informations Étudiant mis à jour avec succès', 'Succès');

        return redirect()->route('etudiants.index');
    }


    public function destroy(Etudiant $etudiant)
    {
        $souscription = Souscription::where('etudiants_id', $etudiant->id)->first();

        if (!$souscription) {
            $etudiant->isdelete = true;
            $etudiant->save();
            notify()->success('Etudiant Supprimer avec succès', 'Succès');
            return redirect()->route('etudiants.index');
        }

        notify()->error('L\'étudiant(e) ' . $etudiant->nom . ' ' . $etudiant->prenom . ' ne peut être supprimé(e)', 'Erreur');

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

    public function statusAbondonner(Request $request)
    {
        $validateData = $request->validate([
            'formation_module' => 'required|exists:formation_module,id',
            'etudiant_id' => 'required|exists:etudiants,id',
        ]);

        // Récupération de la souscription spécifique
        $souscription = Souscription::where('etudiants_id', $request->etudiant_id)
            ->where('formation_module_id', $request->formation_module)
            ->first();



        if ($souscription) {
            // Inversion de l'état de l'abandon
            $souscription->update(['abandonner' => !$souscription->abandonner]);

            // Détermination du message de succès
            $message = $souscription->abandonner ? 'abandonné' : 'repris';

            // Notification de succès
            notify()->success('Module ' . $message . ' avec succès.', 'Succès');
        } else {
            // Gestion du cas où la souscription n'est pas trouvée
            notify()->error('Souscription non trouvée.', 'Erreur');
        }

        return redirect()->back();
    }

    public function mesModules()
    {
        $ModuleEtudiants = Souscription::query()
            ->where('etudiants_id', Auth::user()->etudiant_id)
            ->with([
                'formation_module.formation',
                'formation_module.module',
                'formation_module.formationModuleCours',
            ])->get();
            $mesModules = [];
            foreach ($ModuleEtudiants as $ModuleEtudiant) {
                $module = $ModuleEtudiant->formation_module->module->nom;
                $formation = $ModuleEtudiant->formation_module->formation->nom;

                // Vérifier si le module existe déjà dans le tableau
                if (!isset($mesModules[$module])) {
                    $mesModules[$module] = [
                        'nomModule' => $module,
                        'nomFormation' => $formation,
                        'cours' => [] // Initialiser un tableau pour les cours
                    ];
                }

                // Ajouter les cours dans le module correspondant
                foreach ($ModuleEtudiant->formation_module->formationModuleCours as $formation_module_cours) {
                    $cours = $formation_module_cours->cours->nom;

                    // S'assurer que le cours n'est pas déjà dans la liste des cours
                    if (!in_array($cours, $mesModules[$module]['cours'])) {
                        $mesModules[$module]['cours'][] = $cours;
                    }
                }
            }

        return view('dashboard.etudiant.mesModules', compact('mesModules'));
    }
}
