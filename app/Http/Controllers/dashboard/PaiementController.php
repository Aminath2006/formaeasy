<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Paiement;
use App\Models\Customize;
use App\Models\Formation;
use App\Models\Personnel;
use App\Models\Emargement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\PaiementConfirmedMail;
use App\Mail\PaiementInitiatedMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use App\Models\FormationModuleCoursPersonnel;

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

        $personnels = $personnels->where('peut_donner_cours', true)->get();

        $formations = Formation::where('cloture', 0)->get();
        foreach ($personnels as $personnel) {
            $montant = 0;
            $totalMinutes = 0; // Variable pour stocker le total des minutes

            foreach ($personnel->emargements as $emargement) {
                if ($emargement->paid == false) {
                    $totalMinutes += $this->convertToMinutes($emargement->duration); // Ajoutez les heures converties en minutes
                }
            }

            // Convertir le total des minutes en heures et minutes pour l'affichage
            $totalHours = floor($totalMinutes / 60);
            $remainingMinutes = $totalMinutes % 60;
            $heures = sprintf('%02d:%02d', $totalHours, $remainingMinutes); // Formatage en HH:MM
            $montant = $this->calculerSalaire($heures);

            $data[] = [
                'nom' => $personnel->nom . ' ' . $personnel->prenom,
                'tel' => $personnel->phone,
                'adresse' => $personnel->adresse,
                'montant' => $montant,
                'heures' => $heures,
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

    function calculerSalaire($duree)
    {

        $parametre = Customize::all();
        $tarifHoraire = $parametre[0]->prix_par_heure;
        // Convertir la durée (format HH:MM) en décimal
        $parts = explode(':', $duree);
        $heures = $parts[0];
        $minutes = $parts[1] / 60;

        // Calculer la durée totale en heures décimales
        $totalHeures = $heures + $minutes;

        // Calculer le salaire
        return $totalHeures * $tarifHoraire;
    }

    public function paiementPersonnel(Personnel $personnel)
    {

        $query = Emargement::where('personnels_id', $personnel->id)->where('paid', false);

        if (isset($_GET['filtre'])) {

            if ($_GET['cours'] != "") {
                $query->where('formation_module_cours_id', $_GET['cours']);

            }

            if ($_GET['date-debut'] !== "" && $_GET['date-fin'] !== "") {
                $query->whereBetween('created_at', [$_GET['date-debut'], $_GET['date-fin']]);

            }

        }

        $emargements = $query->get();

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
        $parametre = Customize::all();
        $tarifHoraire = intval( $parametre[0]->prix_par_heure) == 0 ?  $parametre[0]->prix_par_heure : 0;
        return view('dashboard.paiement.create', compact('personnel', 'emargements', 'cours','tarifHoraire'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addPaiement(Request $request)
    {
        $request->validate([
            'emargements' => 'required',
            'montantinput' => 'required',
            'duree-total-input' => 'required',
            'personnels_id' => 'required',
        ]);

        $emargementsIds = json_decode($request->input('emargements'), true);
        $totalAmount = intval($request->input('montantinput'));
        $durerTotal = $request->input('duree-total-input');
        $personnels_id = $request->input('personnels_id');

        if (sizeof($emargementsIds) == 0 || $emargementsIds == null) {
            notify()->error("La personne sélectionnée n'a pas d'émargement disponible", 'erreur');
            return redirect()->back();
        }

        $customize = Customize::all()->last();
        if ( intval($customize->prix_par_heure) == 0 ) {
            notify()->error("Vous devez définir un prix pour l'heure", 'erreur');
            return redirect()->back();
        }

        // Processus de paiement ou autre traitement
        $paiement = new Paiement();
        $paiement->emargements_id = null;
        $paiement->nom = 'paiement du ' . date('Y-m-d H:i');
        $paiement->montant = $totalAmount;
        $paiement->heureTotal = $durerTotal;
        $paiement->personnel_id = $personnels_id;
        $paiement->rejeter = 0;
        $paiement->save();
        foreach ($emargementsIds as $id) {
            $emargement = Emargement::find($id);
            if ($emargement) {
                $emargement->update([
                    'paid' => true,
                    'paiements_id' => $paiement->id
                ]);
            }
            $emargement->save();
        }
        notify()->success('Paiement Éffectué avec success. En Attente De comfirmation du Personnel', 'Succès');
        return redirect()->back();
    }

    public function paiementEnAttente()
    {
        $paiements = Paiement::where('rejeter', 0)
            ->with('emargement')
            ->where('personnel_id', auth()->user()->personnel_id)
            ->orderBy('id', 'desc')
            ->paginate(10);

        if (isset($_POST['btn-confirme'])) {
            $paiement = Paiement::findOrFail($_POST['paiement_id']);

            $paiement->rejeter = 1;
            $paiement->save();

            $personnel = Personnel::find($paiement->personnel_id);
            try {
                // Envoi du mail à l'adresse configurée dans .env
                Mail::to(config('mail.from.address'))->send(new PaiementConfirmedMail($paiement, $personnel));
                notify()->success('Paiement confirmé avec succès', 'Succès');
            } catch (\Exception $e) {
                notify()->error('Échec de l\'envoi de l\'email. Détails : ' . $e->getMessage(), 'Erreur');
            }


            return redirect()->back();
        }

        if (isset($_POST['btn-rejeter'])) {
            $paiement = Paiement::findOrFail($_POST['paiement_id']);

            // Suppression des emargements associés
            $emargements = Emargement::where('paiements_id', $paiement->id)->get();
            foreach ($emargements as $emargement) {
                $emargement->paiements_id = null;
                $emargement->paid = false;
                $emargement->save();
            }
            $paiement->rejeter = 2;
            $paiement->save();

            $personnel = Personnel::find($paiement->personnel_id);
            try {
                // Envoi du mail à l'adresse configurée dans .env
                Mail::to(config('mail.from.address'))->send(new PaiementConfirmedMail($paiement, $personnel));
                notify()->success('Paiement rejeté avec succès', 'Succès');
            } catch (\Exception $e) {
                notify()->error('Échec de l\'envoi de l\'email. Détails : ' . $e->getMessage(), 'Erreur');
            }

            return redirect()->back();
        }

        return view('dashboard.paiement.en-attente', compact('paiements'));
    }


    public function listePaiement()
    {

        $query = Paiement::with(['personnel']);
        if (isset($_GET['filtre'])) {
            $personnel = $_GET['personne'] ?? null;

            if (!empty($personnel)) {
                $query->where('personnel_id', $_GET['personne']);
            }

            if ($_GET['etat'] !== "") {
                $query->where('rejeter', intval($_GET['etat']));

            }

            if ($_GET['date-debut'] !== "" && $_GET['date-fin'] !== "") {
                $query->whereBetween('created_at', [$_GET['date-debut'], $_GET['date-fin']]);
            }
        }
        if (isset($_GET['reset'])) {
            return redirect()->route('liste-paiements');
        }

        $user = auth()->user();
        if (!$user->can('filtre-par-personne-paiement')) {
            $query->where('personnel_id', auth()->user()->personnel_id);
        }

        $query1 = $query;
        $totalpaiements = $query1->orderBy('id', 'desc')->get();
        $paiements = $query->orderBy('id', 'desc')->paginate(10);

        $personnels = Personnel::with('emargements')->where('isdelete', false)
            ->where('peut_donner_cours', true)->get();

        $totale = 0;

        foreach ($totalpaiements as $paiement) {
            $totale = $paiement->montant + $totale;
        }

        return view('dashboard.paiement.liste', compact('personnels', 'paiements', 'totale'));

    }

    public function liste_emargements_paiement($id)
    {
        $paiement = Paiement::find($id);
        $emargements = Emargement::with('formation_module_cours')->where('paiements_id', $paiement->id)->get();
        foreach ($emargements as $emargement) {
            $emargement->cours = $emargement->formation_module_cours->formation_module->formation->nom . ' | ' . $emargement->formation_module_cours->formation_module->module->nom . ' | ' . $emargement->formation_module_cours->cours->nom;
        }
        $html = view('dashboard.paiement.listeemargement', compact('emargements'))->render();
        return Response::json(['html' => $html, 'success' => true, 'paiement' => $paiement]);
    }

    public function toutPayer(Request $request)
    {

        $montant = $request->montantinput;
        $totaleHeur = $request->dureetotalinput;
        $personnels_id = $request->personnels_id;

        $personnel = Personnel::with('emargements', 'user')->where('id', $personnels_id)->first();
        //dd($personnel->emargements);
        $emarguments = $personnel->emargements->filter(function ($emargement) {
            return $emargement->paid == false;
        });

        if (sizeof($emarguments) == 0 || $emarguments == null) {
            notify()->error("La personne sélectionnée n'a pas d'émargement disponible", 'erreur');
            return redirect()->back();
        }

        $customize = Customize::all()->last();
        if ( intval($customize->prix_par_heure) == 0 ) {
            notify()->error("Vous devez définir un prix pour l'heure", 'erreur');
            return redirect()->back();
        }

        $paiement = new Paiement();
        $paiement->emargements_id = null;
        $paiement->nom = 'paiement du ' . date('Y-m-d H:i');
        $paiement->montant = $montant;
        $paiement->heureTotal = $totaleHeur;
        $paiement->personnel_id = $personnels_id;
        $paiement->rejeter = 0;
        $paiement->save();
        foreach ($emarguments as $emargument) {

            $emargement = Emargement::find($emargument->id);
            if ($emargement) {
                $emargement->update([
                    'paid' => true,
                    'paiements_id' => $paiement->id
                ]);
            }
            $emargement->save();
        }


        // Envoi de l'email au personnel
        try {
            Mail::to($personnel->user->email)->send(new PaiementInitiatedMail($paiement, $personnel));
            notify()->success('Paiement initié avec succès. En attente de confirmation du personnel.', 'Succès');
        } catch (\Exception $e) {
            notify()->error('Échec de l\'envoi de l\'email. Veuillez réessayer. Détails : ' . $e->getMessage(), 'Erreur');
        }

        return redirect()->back();


    }

}
