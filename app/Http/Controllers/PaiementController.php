<?php

namespace App\Http\Controllers;

use App\Models\Emargement;
use App\Models\Formation;
use App\Models\Paiement;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::with('emargements')->get();
        $data = [];
        $formations = Formation::all();
        foreach ($personnels as $personnel) {
            $montant = 0;
            foreach ($personnel->emargements as $emargement) {
                if ($emargement->paid == 0) {
                    $montant += $emargement->montant;
                }
            }
            $data[] = [
                'nom' => $personnel->nom,
                'tel' => $personnel->phone,
                'adresse' => $personnel->adresse,
                'montant' => $montant,
                'id' => $personnel->id,
            ];
        }
        return view('dashboard.paiement.index', compact('data', 'formations'));
    }

    public function filter(Request $request)
    {
        $request->validate([
            'formation_id'=> 'required|exists:formations,id',
            'module_id'=> 'nullable|exists:modules,id',
        ]);

        $personnels = Personnel::with('emargements')->get();
        $data = [];
        $formation = Formation::findOrFail($request->formation_id);

        foreach ($personnels as $personnel) {
            $montant = 0;
            foreach ($personnel->emargements as $emargement) {
                if ($emargement->paid == 0 && $emargement->formation_module_cours->formation_id == $formation->id ) {
                    $montant += $emargement->montant;
                }
            }
            $data[] = [
                'nom' => $personnel->nom,
                'tel' => $personnel->phone,
                'adresse' => $personnel->adresse,
                'montant' => $montant,
                'id' => $personnel->id,
            ];
        }
        $html = view('dashboard.paiement.filter', compact('data'));

        return response()->json(['html'=> $html, 'success'=> true]);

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
        $paiementComfirmer = [];
        $paiementEnAttente = [];
        foreach ($paiements as $paiement) {
            if ($paiement->status == 1 ) {
                $paiementComfirmer[] = $paiement;
            } else {
                $paiementEnAttente[] = $paiement;
            }
        }

        return view('dashboard.paiement.create', compact('personnel', 'emargements', 'paiements', 'paiementComfirmer', 'paiementEnAttente'));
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
            $emargement  = Emargement::findOrFail($list);
            $paiement = new Paiement();
            $paiement->emargements_id = $emargement->id;
            $emargement->paid = 1;
            $emargement->save();
            $paiement->save();
        }


        return redirect()->back()->with('success', 'Paiement Éffectué avec success. En Attente De comfirmation du Personnel');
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
            'paiement_id'=> 'required|exists:paiements,id',
        ],
        [
            'paiement_id.required' => 'Le Paiement est obligatoire.',
            'paiement_id.exists' => 'Le Paiment n\'existe pas' ,
        ]);

        $paiement =  Paiement::findOrFail($request['paiement_id']);

        $paiement->status = 1;
        $paiement->save();

        return redirect()->back()->with('success',   'Paiement Comfirmer Avec Success');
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
