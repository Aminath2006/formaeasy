<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Emargement;
use App\Models\Formation;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\Paiement;
use App\Models\Personnel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::with('emargements')->where('isdelete', false);
        $data = [];
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $personnels = $personnels->where(function ($query) use ($q) {
                $query->where('nom', 'LIKE', '%' . $q . '%')
                    ->orWhere('prenom', 'LIKE', '%' . $q . '%');
            });
        }
        if (isset($_GEt['reset'])) {
            $_GEt['search'] = null;
            return redirect()->route('paiments.index');
        }

        $personnels = $personnels->get();

        $formations = Formation::where('cloture', 0)->get();
        foreach ($personnels as $personnel) {
            $montant = 0;
            $totalMinutes = 0; // Variable pour stocker le total des minutes

            foreach ($personnel->emargements as $emargement) {
                if ($emargement->paid == 0) {
                    $montant += $emargement->montant;
                    $totalMinutes += $this->convertToMinutes($emargement->duration); // Ajoutez les heures converties en minutes
                }
            }

            // Convertir le total des minutes en heures et minutes pour l'affichage
            $totalHours = floor($totalMinutes / 60);
            $remainingMinutes = $totalMinutes % 60;

            $data[] = [
                'nom' => $personnel->nom . ' ' . $personnel->prenom,
                'tel' => $personnel->phone,
                'adresse' => $personnel->adresse,
                'montant' => $montant,
                'heures' => sprintf('%02d:%02d', $totalHours, $remainingMinutes), // Formatage en HH:MM
                'id' => $personnel->id,
            ];
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];

            $pdf = PDF::loadView('pdf.personnelPaiementList', compact('data', 'formations'))
                ->setPaper('A4');
            return $pdf->download('ListePersonnelPaiement.pdf');
        }

        return view('dashboard.paiement.index', compact('data', 'formations', 'q'));
    }

    public function convertToMinutes($time)
    {
        list($hours, $minutes) = explode(':', $time);
        return ($hours * 60) + $minutes;
    }

    public function filter(Request $request)
    {
        if ($request->fmc_id == 'all') {
            $emargements = Emargement::where('paid', 0)->where('personnels_id', $request['personnel_id'])->get();
        } else {

        $request->validate([
            'fmc_id' => 'required|exists:formation_module_cours,id',
            'personnel_id' => 'required|exists:personnels,id',
        ]);
        $emargements = Emargement::where('personnels_id', $request['personnel_id'])->where('formation_module_cours_id', $request['fmc_id'])->where('paid', 0)->get();

        }

        $html = view('dashboard.paiement.filter', compact('emargements'))->render();

        return response()->json(['html' => $html, 'success' => true]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function paiementPersonnel(Personnel $personnel)
    {

        $emargements = Emargement::where('personnels_id', $personnel->id)->where('paid', 0)->get();
        $paiements = Paiement::with('emargement')->get();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
            ->get();

        $cours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            if ($fmc_personnel->personnels_id === $personnel->id) {
                $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $cours[] = [
                'nom' => $formationName . ' | ' . $moduleName . ' | ' . $coursName,
                'id' => $fmc->id
            ];
            }
        }
        $somme_total = null;

        foreach ($emargements as $emargement) {
            $somme_total += $emargement->montant;
        }

        return view('dashboard.paiement.create', compact('personnel', 'emargements', 'paiements', 'cours', 'somme_total'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
                'emargements_id' => 'required',
            ]
            , [
                'emargement_id.required' => 'Le nom est obligatoire.',
                'emargement_id.exists' => 'Le fichier PDF est obligatoire.',


            ]);
        $checked_list = $request['emargements_id'];
        $lists = explode(",", $checked_list);
        foreach ($lists as $list) {
            $emargement = Emargement::findOrFail($list);
            $paiement = new Paiement();
            $paiement->emargements_id = $emargement->id;
            $emargement->paid = 1;
            $emargement->save();
            $paiement->save();
        }

        notify()->success('Paiement Éffectué avec success. En Attente De comfirmation du Personnel', 'Succès');

        return redirect()->back();
    }

    public function create_comfirme_paiement()
    {
        $paiements = Paiement::where('status', 0)->with('emargement')->get();
        $paiementsEnAttente = [];
        foreach ($paiements as $paiement) {
            if ($paiement->emargement->personnels_id == Auth::user()->id && $paiement->status == 0) {
                $paiementsEnAttente[] = $paiement;
            }
        }

        return view('dashboard.paiement.en-attente', compact('paiementsEnAttente'));
    }

    public function comfirme_paiement(Request $request)
    {
        $request->validate([
            'paiement_id' => 'required|exists:paiements,id',
        ],
            [
                'paiement_id.required' => 'Le Paiement est obligatoire.',
                'paiement_id.exists' => 'Le Paiment n\'existe pas',
            ]);

        $paiement = Paiement::findOrFail($request['paiement_id']);

        $paiement->status = 1;
        $paiement->save();
        notify()->success('Paiement Comfirmer Avec Success', 'Succès');

        return redirect()->back();
    }

    public function filterByPeriode(Request $request)
    {
        $request->validate([
            'date-debut' => 'required|date',
            'date-fin' => 'required|date',
            'personnel_id' => 'required|exists:personnels,id',
        ]);

        $emargements = Emargement::where('personnels_id', $request['personnel_id'])->where('created_at', '>=', $request['date-debut'])->where('created_at', '<=', $request['date-fin'])->where('paid', 0)->get();
        $paiements = Paiement::with('emargement')->get();
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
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
        $somme_total = null;

        foreach ($emargements as $emargement) {
            $somme_total += $emargement->montant;
        }

        $personnel = Personnel::findOrFail($request['personnel_id']);

        return view('dashboard.paiement.create', compact('personnel', 'emargements', 'paiements', 'cours', 'somme_total'));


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
