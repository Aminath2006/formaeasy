<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Customize;
use App\Models\Emargement;
use App\Models\FormationModuleCours;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\Personnel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmargementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emargements = Emargement::with('paiement')->paginate(20);
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('cloture', 0)
            ->with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }
        foreach ($emargements as $emargement) {
            $emargement->cours = $emargement->formation_module_cours->formation_module->formation->nom . ' | ' . $emargement->formation_module_cours->formation_module->module->nom . ' | ' . $emargement->formation_module_cours->cours->nom;
        }
        $personnel = Personnel::findOrFail(Auth::user()->personnel_id);
        return view('dashboard.emargement.index', compact('emargements', 'formation_module_cours_personnels', 'cours', 'personnel'));
    }

    public function nonPayer()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $emargements = Emargement::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->paginate(20);
        $otherEmargements = Emargement::where('paid', 0)
            ->where('created_at', '<', $startOfMonth)
            ->paginate(20);

        $formation_module_cours = collect();

        $formation_module_cours_personnels = FormationModuleCoursPersonnel::all();
        foreach ($formation_module_cours_personnels as $formation_module_cours_personnel) {
            $formation_module_cours->push($formation_module_cours_personnel->formation_module_cours);
        }

        $cours = [];
        foreach ($formation_module_cours as $fmc) {
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }
        return view('dashboard.emargement.non-payer', compact('emargements', 'otherEmargements', 'cours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.emargement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'duration' => 'required|regex:/^([0-9]{1,2}):([0-9]{2})$/',
            'cours' => 'required|exists:formation_module_cours,id', // Vérifie que le cours existe dans la table formation_module_cours
        ], [
            'cours.required' => 'Le cours est obligatoire.',
            'cours.exists' => 'Le cours sélectionné est invalide.',
        ]);

        $customize = Customize::all()->last();
        if (!isset($customize)) {
            notify()->error('Veuillez Voir L\administrateur Système Pour Qu\'il Configure L\'option prix par Unitée D\Heure', 'Erreur');

            return back();
        }

        $duree = $request['duration'];
        $dure = Carbon::parse($duree)->format('H');
        $minute = Carbon::parse($duree)->format('i');
        $minuteToHour = $minute / 60;
        $dure += $minuteToHour;
        $montant = $dure * $customize->prix_par_heure;
        $formation_module_cours_personnel = FormationModuleCoursPersonnel::where('form_mod_cours_id', $request['cours'])->first();
        $emargement = Emargement::create([
            'duration' => $duree,
            'montant' => $montant,
            'formation_module_cours_id' => $request['cours'],
            'personnels_id' => $formation_module_cours_personnel->personnels_id,
        ]);
        notify()->success('Emargement Ajouter avec succes.', 'Succès');

        return back();
    }

    public function filter(Request $request)
    {
        $emargements = Emargement::with('formation_module_cours')->with('paiement');

        if ($request->cours != 'all') {
            $emargements = $emargements->where('formation_module_cours_id', $request['cours']);
        }

        if ($request['date-debut'] && $request['date-fin']) {
            $emargements = $emargements->whereBetween('created_at', [$request['date-debut'], $request['date-fin']]);
        }

        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where('cloture', 0)
            ->with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }
        $emargements = $emargements->paginate(20);
        foreach ($emargements as $emargement) {
            $emargement->cours = $emargement->formation_module_cours->formation_module->formation->nom . ' | ' . $emargement->formation_module_cours->formation_module->module->nom . ' | ' . $emargement->formation_module_cours->cours->nom;
        }
        $personnel = Personnel::findOrFail(Auth::user()->personnel_id);
         $current = FormationModuleCours::findOrFail($request['cours']);
        $current->nom = $current->formation_module->formation->nom .' | '. $current->formation_module->module->nom .' | '. $current->cours->nom ;

        return view('dashboard.emargement.index', compact('emargements', 'formation_module_cours_personnels', 'cours', 'personnel',  'current'));
    }

    public function filterPersonnel(Request $request)
    {
        $emargements = Emargement::where('personnels_id', Auth::user()->personnel_id)->with('formation_module_cours');
        if ($request->cours != 'all') {
            $emargements =$emargements->where('formation_module_cours_id', $request['cours']);
        }
        if ($request['date-debut'] && $request['date-fin']) {
            $emargements = $emargements->whereBetween('created_at', [$request['date-debut'], $request['date-fin']]);
        }

        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where([['cloture', 0], ['personnels_id', Auth::user()->personnel_id]])
            ->with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }

        $emargements = $emargements->paginate(20);

        foreach ($emargements as $emargement) {
            $emargement->cours = $emargement->formation_module_cours->formation_module->formation->nom . ' | ' . $emargement->formation_module_cours->formation_module->module->nom . ' | ' . $emargement->formation_module_cours->cours->nom;
        }

        $personnel = Personnel::findOrFail(Auth::user()->personnel_id);
         $current = FormationModuleCours::findOrFail($request['cours']);
        $current->nom = $current->formation_module->formation->nom .' | '. $current->formation_module->module->nom .' | '. $current->cours->nom ;
        return view('dashboard.emargement.personnel', compact('emargements', 'formation_module_cours_personnels', 'cours', 'personnel', 'current'));
    }

    public function nonPayerFilter(Request $request)
    {

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $emargements = Emargement::whereBetween('created_at', [$startOfMonth, $endOfMonth]);

        $otherEmargements = Emargement::where('created_at', '<', $startOfMonth);

        if ($request->cours != 'all') {
            $emargements = $emargements->where('formation_module_cours_id', $request['cours']);
            $otherEmargements = $otherEmargements->where('formation_module_cours_id', $request['cours']);
        }

        if ($request['date-debut'] && $request['date-fin']) {
            $emargements = $emargements->whereBetween('created_at', [$request['date-debut'], $request['date-fin']]);
            $otherEmargements = $otherEmargements->whereBetween('created_at', [$request['date-debut'], $request['date-fin']]);
        }

        $formation_module_cours = collect();

        $formation_module_cours_personnels = FormationModuleCoursPersonnel::all();
        foreach ($formation_module_cours_personnels as $formation_module_cours_personnel) {
            $formation_module_cours->push($formation_module_cours_personnel->formation_module_cours);
        }

        $cours = [];
        foreach ($formation_module_cours as $fmc) {
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }

        $otherEmargements = $otherEmargements->paginate(20);
        $emargements = $emargements->paginate(20);

        $current = FormationModuleCours::findOrFail($request['cours']);
        $current->nom = $current->formation_module->formation->nom .' | '. $current->formation_module->module->nom .' | '. $current->cours->nom ;
        return view('dashboard.emargement.non-payer', compact('emargements', 'otherEmargements', 'cours', 'current'));
    }

    public function personnel_view()
    {
        $emargements = Emargement::where('personnels_id', Auth::user()->personnel_id)->with('paiement')->paginate(12);
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::where([['cloture', 0], ['personnels_id', Auth::user()->personnel_id]])
            ->with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
        }
        foreach ($emargements as $emargement) {
            $emargement->cours = $emargement->formation_module_cours->formation_module->formation->nom . ' | ' . $emargement->formation_module_cours->formation_module->module->nom . ' | ' . $emargement->formation_module_cours->cours->nom;
        }
        $personnel = Personnel::findOrFail(Auth::user()->personnel_id);
        return view('dashboard.emargement.personnel', compact('emargements', 'formation_module_cours_personnels', 'cours', 'personnel'));
    }
}
