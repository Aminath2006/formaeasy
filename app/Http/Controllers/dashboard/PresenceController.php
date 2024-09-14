<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\Personnel;
use App\Models\Presence;
use App\Models\Souscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    public function index()
    {
        $user_personnel_id = Auth::user()->personnel_id;
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('personnels_id', $user_personnel_id)
            ->where('cloture', 0)
            ->with(['formation_module_cours.formation_module.formation', 'formation_module_cours.formation_module.module', 'formation_module_cours.cours'])
            ->get();

        $formation_module_cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $formation = $fmc->formation_module;
            $formationName = $formation->formation->nom;
            $moduleName = $formation->module->nom;
            $coursName = $fmc->cours->nom;

            // Grouper par module au sein de la formation
            $formation_module_cours[] = [
                'id' => $fmc->id,
                'fm_id' => $fmc->formation_module->id,
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
            ];
        }
        return view('dashboard.presence.index', compact('formation_module_cours'));
    }

    public function getListEtudiantFromModule(Request $request)
    {
        $request->validate([
            'formation_module_id' => 'required|exists:formation_module,id',
        ]);

        $etudiants = Souscription::query()
            ->where('formation_module_id', $request->input('formation_module_id'))
            ->pluck('etudiants_id')
            ->toArray();

        $etudiants = Etudiant::whereIn('id', $etudiants)->get();

        $html = view('dashboard.presence.listetudiants', compact('etudiants'))->render();
        return response()->json(['html' => $html, 'success' => true]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'formation_module_cours_id' => 'required|exists:formation_module_cours,id',
            'etudiants' => 'required|array',
            'etudiants.*.etudiant_id' => 'required|exists:etudiants,id',
            'etudiants.*.statut' => 'required|boolean',
        ]);

        try {
            foreach ($request->etudiants as $etudiant) {
                // Vérifier si la présence existe déjà pour le même professeur, étudiant, cours et date
                // $existe = Presence::where('personnels_id', Auth::user()->personnel_id)
                //     ->where('etudiants_id', $etudiant['etudiant_id'])
                //     ->where('formation_module_cours_id', $request['formation_module_cours_id'])
                //     ->whereDate('created_at', now()->toDateString()) // Vérifier par rapport à la date actuelle
                //     ->exists();

                // if ($existe) {
                //     return response()->json([
                //         'success' => false,
                //         'message' => 'La présence a déjà été enregistrée pour ces étudiants dans ce cours aujourd\'hui.'
                //     ]);
                // }

                // Créer la présence si elle n'existe pas
                Presence::create([
                    'personnels_id' => Auth::user()->personnel_id,
                    'etudiants_id' => $etudiant['etudiant_id'],
                    'formation_module_cours_id' => $request['formation_module_cours_id'],
                    'statut' => $etudiant['statut'],
                ]);
            }

            $message = 'Présence marquée avec succès';
            return response()->json(['success' => true, 'message' => $message]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }




    public function show($id)
    {
        //
    }


    // PARTIE FILTRE DE L'ADMIN //


    public function voir_list_presence()
    {
        $formations = Formation::where('cloture', 0)
            ->where('isdelete', false)
            ->get();
        $personnels = Personnel::where('peut_donner_cours', true)->get();
        return view('dashboard.presence.listpresence', compact('formations', 'personnels'));
    }

    public function formationGet(Request $request)
    {
        $data = $request->validate([
            'formation_id' => 'required|exists:formations,id',
        ]);
        $formation = Formation::find($data['formation_id']);
        $modules = $formation->modules; // get all module
        if ($modules->count() > 0) {
            return response()->json(['success' => true, 'modules' => $modules]);
        }
    }


    public function moduleGet(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'formation_id' => 'required|exists:formations,id',
        ]);

        $formation_module = FormationModule::where('module_id', $request->module_id)
            ->where('cloture', 0)
            ->where('formation_id', $request->formation_id)
            ->first();

        $fmcs = FormationModuleCours::where('formation_module_id', $formation_module->id)->with('cours')->where('cloture', 0)->get();
        $cours = [];
        foreach ($fmcs as $fmc) {
            $cours[] = [
                'id' => $fmc->cours->id,
                'nom' => $fmc->cours->nom
            ];
        }
        if ($cours > 0) {
            return response()->json(['success' => true, 'cours' => $cours]);
        } else {
            return response()->json(['success' => false, 'cours' => []]);
        }
    }

    public function filterPresences(Request $request)
    {
        // Initialisation de la requête
        $query = Presence::with([
            'formationModuleCours' => function ($query) {
                $query->with(['formation_module' => function ($query) {
                    $query->with(['formation', 'module']);
                }]);
            },
            'formationModuleCours.cours',
            'etudiant',
            'personnel'
        ]);

        // Filtrage par formation
        if ($request->filled('formation')) {
            $query->whereHas('formationModuleCours.formation_module.formation', function ($q) use ($request) {
                $q->where('id', $request->formation);
            });
        }

        // Filtrage par module
        if ($request->filled('module')) {
            if ($request->module != 'all') {
                $query->whereHas('formationModuleCours.formation_module.module', function ($q) use ($request) {
                    $q->where('id', $request->module);
                });
            }
        }

        // Filtrage par cours
        if ($request->filled('cours')) {
            if ($request->cours != 'all') {
                $query->whereHas('formationModuleCours', function ($q) use ($request) {
                    $q->where('cours_id', $request->cours);
                });
            }
        }

        // Filtrage par statut
        if ($request->filled('statut')) {
            if ($request->statut != 'all') {
                $query->where('statut', $request->statut);
            }
        }

        // Filtrage par date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filtrage par personnel
        if ($request->filled('personnel')) {
            if ($request->personnel != 'all') {
                $query->where('personnels_id', $request->personnel);
            }
        }

        // Filtrage par plage de dates
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Filtrage par étudiant
        if ($request->filled('etudiant')) {
            $search = $request->etudiant;
            $query->whereHas('etudiant', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        // Récupération des résultats
        $presences = $query->paginate(20);

        // Vérification si des résultats ont été trouvés
        if ($presences->isEmpty()) {
            return response()->json(['html' => '<tr><td colspan="8" class="text-center">Aucune présence trouvée</td></tr>', 'success' => false]);
        }
        // Rendu de la vue
        $html = view('dashboard.presence.tableBody', compact('presences'))->render();

        return response()->json(['html' => $html, 'success' => true]);
    }


    public function getPresencePdf(Request $request)
    {
        $query = Presence::with([
            'formationModuleCours' => function ($query) {
                $query->with(['formation_module' => function ($query) {
                    $query->with(['formation', 'module']);
                }]);
            },
            'formationModuleCours.cours',
            'etudiant',
            'personnel'
        ]);

        // Filtrage par formation
        if ($request->filled('formation')) {
            $query->whereHas('formationModuleCours.formation_module.formation', function ($q) use ($request) {
                $q->where('id', $request->formation);
            });
        }

        // Filtrage par module
        if ($request->filled('module')) {
            if ($request->module != 'all') {
                $query->whereHas('formationModuleCours.formation_module.module', function ($q) use ($request) {
                    $q->where('id', $request->module);
                });
            }
        }

        // Filtrage par cours
        if ($request->filled('cours')) {
            if ($request->cours != 'all') {
                $query->whereHas('formationModuleCours', function ($q) use ($request) {
                    $q->where('cours_id', $request->cours);
                });
            }
        }

        // Filtrage par statut
        if ($request->filled('statut')) {
            if ($request->statut != 'all') {
                $query->where('statut', $request->statut);
            }
        }

        // Filtrage par date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filtrage par personnel
        if ($request->filled('personnel')) {
            if ($request->personnel != 'all') {
                $query->where('personnels_id', $request->personnel);
            }
        }

        // Filtrage par plage de dates
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Filtrage par étudiant
        if ($request->filled('etudiant')) {
            $search = $request->etudiant;
            $query->whereHas('etudiant', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        // Récupération des résultats
        $presences = $query->get();

        // Génération du PDF
        $pdf = Pdf::loadView('pdf.presences', compact('presences'));

        // Téléchargement du PDF
        return $pdf->download('Liste_de_presence.pdf');
    }
    public function voir_list_presence_personnel()
    {
        $user_personnel_id = Auth::user()->personnel_id;
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('personnels_id', $user_personnel_id)
            ->where('cloture', 0)
            ->with(['formation_module_cours.formation_module.formation', 'formation_module_cours.formation_module.module', 'formation_module_cours.cours'])
            ->get();

        $formation_module_cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $formation = $fmc->formation_module;
            $formationName = $formation->formation->nom;
            $moduleName = $formation->module->nom;
            $coursName = $fmc->cours->nom;

            // Grouper par module au sein de la formation
            $formation_module_cours[] = [
                'id' => $fmc->id,
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
            ];
        }
        return view('dashboard.presence.listpresence_personnel', compact('formation_module_cours'));
    }

    public function filterPresences_personnel(Request $request)
    {
        // Récupération du personnel connecté
        $currentPersonnelId = Auth::user()->personnel_id;

        // Initialisation de la requête
        $query = Presence::with([
            'formationModuleCours',
            'etudiant',
        ]);

        // Filtrage par formation_module_cours
        if ($request->filled('formation_module_cours')) {
            $query->where('formation_module_cours_id', $request->formation_module_cours);
        }

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrage par date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        // Filtrage par etudiant
        if ($request->filled('etudiant')) {
            $search = $request->etudiant;
            $query->whereHas('etudiant', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%");
            });
        }
        // Filtrage par personnel connecté actuel
        $query->where('personnels_id', $currentPersonnelId);

        // Récupération des résultats
        $presences = $query->paginate(20);

        // Vérification si des résultats ont été trouvés
        if ($presences->isEmpty()) {
            return response()->json(['html' => '<tr><td colspan="5" class="text-center">Aucune présence trouvée</td></tr>', 'success' => false]);
        }

        // Rendu de la vue
        $html = view('dashboard.presence.tableBody_personnel', compact('presences'))->render();

        return response()->json(['html' => $html, 'success' => true]);
    }


    public function getPresencePdf_personnel(Request $request)
    {
        // Récupération du personnel connecté
        $currentPersonnelId = Auth::user()->personnel_id;

        // Initialisation de la requête
        $query = Presence::with([
            'formationModuleCours',
            'etudiant',
        ]);

        // Filtrage par formation_module_cours
        if ($request->filled('formation_module_cours')) {
            $query->where('formation_module_cours_id', $request->formation_module_cours);
        }

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrage par date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filtrage par etudiant
        if ($request->filled('etudiant')) {
            $search = $request->etudiant;
            $query->whereHas('etudiant', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%");
            });
        }
        // Filtrage par personnel connecté actuel
        $query->where('personnels_id', $currentPersonnelId);

        // Récupération des résultats
        $presences = $query->get();

        // Génération du PDF
        $pdf = PDF::loadView('pdf.presences', compact('presences'));

        return $pdf->download('Liste_de_presence.pdf');
    }
}
