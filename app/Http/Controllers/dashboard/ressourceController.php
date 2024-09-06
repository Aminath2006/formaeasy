<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\Ressource;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ressourceController extends Controller
{
    public function index( Request $request )
    {
        $formations = Formation::where('isdelete', false)->get();
         $query = Ressource::with('formation')->where('isdelete', false);
        if(sizeof($formations) > 0)
        {
            $query->where('formation_id', $formations[0]?->id);
        }

        if (isset($_GET['filterd'])) {
            $query = Ressource::with('formation')->where('isdelete', false);

            $formation_id = $_GET['tab-formation_id'] ?? null;
            $nom = $_GET['nom'] ?? null;
            $date_debut = $_GET['date_debut'] ?? null;
            $date_fin = $_GET['date_fin'] ?? null;

            $data=[
                'nom'=> $nom,
                'date_debut'=>$date_debut,
                'date_fin'=>$date_fin,
                'tab-formation_id'=>$formation_id
            ];


            if (!empty($formation_id)) {
                $query->where('formation_id', $formation_id);
            }

            if (!empty($nom)) {
                $query->where('nom', 'like', '%' . $nom . '%');
            }

            if (!empty($date_debut)) {
                $query->whereDate('created_at', '>=', $date_debut);
            }

            if (!empty($date_fin)) {
                $query->whereDate('created_at', '<=', $date_fin);
            }


        }

        $allRessources = $query;
        $sommeTotal = $allRessources->sum('prix');

        $ressources = $query->paginate(20);


        return view('dashboard.ressources.index', compact('ressources', 'formations','sommeTotal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'formation_id' => 'required|exists:formations,id'
        ],[
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'prix.required' => 'le prix est obligatoire.',
            'prix.numeric' => 'le prix doit être un nombre.',

            'formation_id.required'=>' vous devez choisir une formation '
        ]);

        Ressource::create($request->all());
        notify()->success('Ressource ajoutée avec succès.', 'Succès');

        return redirect()->route('get.ressource.journalier');
    }

    public function show(Ressource $ressource)
    {
        return view('dashboard.ressources.show', compact('ressource'));
    }

    public function edit(Ressource $ressource)
    {

        $formations = Formation::where('isdelete', false)->get();
        $query = Ressource::with('formation')->where('isdelete', false);
        if(sizeof($formations) > 0)
        {
            $query->where('formation_id', $formations[0]?->id);
        }

        if (isset($_GET['filterd'])) {
            $query = Ressource::with('formation')->where('isdelete', false);

            $formation_id = $_GET['tab-formation_id'] ?? null;
            $nom = $_GET['nom'] ?? null;
            $date_debut = $_GET['date_debut'] ?? null;
            $date_fin = $_GET['date_fin'] ?? null;

            if (!empty($formation_id)) {
                $query->where('formation_id', $formation_id);
            }

            if (!empty($nom)) {
                $query->where('nom', 'like', '%' . $nom . '%');
            }

            if (!empty($date_debut)) {
                $query->whereDate('created_at', '>=', $date_debut);
            }

            if (!empty($date_fin)) {
                $query->whereDate('created_at', '<=', $date_fin);
            }


        }

        $allRessources = $query;
        $sommeTotal = $allRessources->sum('prix');

        $ressources = $query->paginate(20);

        return view('dashboard.ressources.edit', compact('ressource', 'formations','sommeTotal','ressources'));
    }

    public function update(Request $request, Ressource $ressource)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'formation_id' => 'required|exists:formations,id'
        ]);

        $ressource->update($request->all());
        notify()->success('Ressource mise à jour avec succès.', 'Succès');

        return redirect()->route('get.ressource.journalier');
    }

    public function destroy(Ressource $ressource)
    {
        $ressource->delete();
        notify()->success('Ressource supprimée avec succès.', 'Succès');

        return redirect()->route('get.ressource.journalier');
    }

    public function get_ressources (Request $request) {

        $validation = $this->validate($request, [
            'type' => 'required',
            'formationId' => 'required|exists:formations,id',
        ]);

        $ressources = Ressource::query()
            ->where('formation_id', $validation['formationId'])
            ->where('type', $validation['type'])
            ->get();

            $html = view('dashboard.formation.listressource', compact('ressources'))->render();

            return response()->json(['html' => $html]);
    }

    public function ressourceJournalier () {

        $date = date('Y-m-d');

        $formations = Formation::where('isdelete', false)->get();
        $query = Ressource::with('formation')->where('isdelete', false);
        if(sizeof($formations) > 0)
        {
            $query->where('formation_id', $formations[0]?->id)
            ->whereDate('created_at', $date);
        }

        if (isset($_GET['filterd'])) {
            $query = Ressource::with('formation')->where('isdelete', false)
                ->whereDate('created_at', $date);

            $formation_id = $_GET['tab-formation_id'] ?? null;
            $nom = $_GET['nom'] ?? null;


            if (!empty($formation_id)) {
                $query->where('formation_id', $formation_id);
            }

            if (!empty($nom)) {
                $query->where('nom', 'like', '%' . $nom . '%');
            }
        }

        $allRessources = $query;
        $ressources = $query->paginate(20);

        $sommeTotal = $allRessources->sum('prix');

        return view('dashboard.ressources.ressourceJournalier', compact('ressources', 'formations','sommeTotal'));
    }

    public function getRessourceJournalier (Request $request) {
        $validation = $this->validate($request, [
            'type_ressource' => 'required',
        ]);
        $date = date('Y-m-d');

        $ressources = Ressource::query()
            ->where('type', $validation['type_ressource'])
            ->whereDate('created_at', $date)
            ->get();
        $sommeTotal = $ressources->sum('prix');
        $html = view('dashboard.ressources.listressourceJournalier', compact('ressources'))->render();
        return response()->json(['html' => $html, 'sommeTotal' => $sommeTotal]);
    }

    public function pdfressource( Request $request )
    {

        $query = Ressource::with('formation')->where('isdelete', false);

            $formation_id = $_GET['tab-formation_id_input'] ?? null;
            $nom = $_GET['nom_input'] ?? null;
            $date_debut = $_GET['date_debut_input'] ?? null;
            $date_fin = $_GET['date_fin_input'] ?? null;

            if (!empty($formation_id)) {
                $query->where('formation_id', $formation_id);
            }

            if (!empty($nom)) {
                $query->where('nom', 'like', '%' . $nom . '%');
            }

            if (!empty($date_debut)) {
                $query->whereDate('created_at', '>=', $date_debut);
            }

            if (!empty($date_fin)) {
                $query->whereDate('created_at', '<=', $date_fin);
            }

        $allRessources = $query;
        $sommeTotal = $allRessources->sum('prix');

            $ressources = $query->get();


            $pdf = PDF::loadView('pdf.ressourcePdf', compact('ressources','sommeTotal'));

           return $pdf->download('Liste_des_ressources.pdf');
     }

    public function pdfressourceJournalier( Request $request )
    {

        $formation_id = $_GET['tab-formation_id_input'] ?? null;
        $nom = $_GET['nom_input'] ?? null;

        $date = date('Y-m-d');

        $query = Ressource::with('formation')->where('isdelete', false)
            ->whereDate('created_at', $date);

        if (!empty($formation_id)) {
            $query->where('formation_id', $formation_id);
        }

        if (!empty($nom)) {
            $query->where('nom', 'like', '%' . $nom . '%');
        }

        $allRessources = $query;
        $sommeTotal = $allRessources->sum('prix');


        $ressources = $query->get();

        $pdf = PDF::loadView('pdf.ressourcePdf', compact('ressources','sommeTotal'));

        return $pdf->download('Liste_des_ressources.pdf');
    }
 }
