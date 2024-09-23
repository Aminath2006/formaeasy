<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Customize;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class CertificationController extends Controller
{
    public function index()
    {

        $formations = Formation::where('cloture', 1)->get();
        $etudiants = [];
        if (isset($_GET['btn-filter']))
        {
            $search = $_GET['search'];
            $formationId = $_GET['formation-select'];
            $moduleId = $_GET['module-select'];
            $curr_formation = Formation::findOrFail($formationId);
            $curr_module = Module::findorFail($moduleId);
            $etudiants = [];

            $formationModule = FormationModule::where('formation_id', $formationId)
                ->where('module_id', $moduleId)
                ->with(['souscriptions.etudiant']) // Charger les souscriptions et les étudiants associés
                ->get();
            foreach ($formationModule as $fm) {
                foreach ($fm->souscriptions as $souscription) {
                    $etudiants[] = $souscription->etudiant;
                }
            }
            if (isset($search)) {
                $etudiants = array_filter($etudiants, function ($etudiant) use ($search) {
                    return stripos($etudiant->nom, $search) === 0 || stripos($etudiant->prenom, $search) === 0;
                });
            }
            return view('dashboard.certification.index', compact('formations','etudiants','curr_formation','curr_module'));
        }
        return view('dashboard.certification.index', compact('formations','etudiants'));
    }

    public function filter(Request $request)
    {
        $curr_formation = Formation::findOrFail($request['formation-select']);
        $modules = null;
        $cours = null;
        $curr_module = null;
        // Initialiser un tableau pour stocker les étudiants
        $etudiants = [];
        $formations = Formation::where('cloture', 0)->where('id', '!=', $curr_formation->id)->get();

        $curr_module = Module::findOrFail($request['module-select']);
        $formationModule = FormationModule::where('formation_id', $curr_formation->id)
                ->where('module_id', $curr_module->id)
                ->with('souscriptions.etudiant') // Charger les souscriptions et les étudiants associés
                ->get();


            // Parcourir chaque formation_module
            foreach ($formationModule as $fm) {
                // Parcourir chaque souscription associée
                foreach ($fm->souscriptions as $souscription) {
                    // Ajouter l'étudiant associé à la souscription dans le tableau
                    $etudiants[] = $souscription->etudiant;
                }
            }

        return view('dashboard.certification.index', compact('formations', 'curr_formation', 'modules', 'cours', 'curr_module', 'etudiants'));

    }

    public function generate(Request $request)
    {
        $formation = Formation::findOrFail($request['formation']);
        $module = Module::findOrFail($request['module']);
        $etudiant = Etudiant::findOrFail($request['etudiant']);
        $customize = Customize::all()->last();
        $appName = $customize->appName;
        // return view('pdf.certificat', compact('formation', 'module', 'etudiant', 'appName', 'customize'));
         $pdf = PDF::loadView('pdf.certificat', compact('formation', 'module', 'etudiant','appName', 'customize'))
            ->setPaper('A4', 'landscape');
        return $pdf->download('certificat.pdf');
    }

    public function search_etudiant(Request $request)
    {
        $search = $request['search'];
        $formationId = $request['formation_id'];
        $moduleId = $request['module_id'];
        $curr_formation = Formation::findOrFail($formationId);
        $curr_module = Module::findorFail($moduleId);
        $etudiants = [];

        $formationModule = FormationModule::where('formation_id', $formationId)
            ->where('module_id', $moduleId)
            ->with(['souscriptions.etudiant']) // Charger les souscriptions et les étudiants associés
            ->get();

        foreach ($formationModule as $fm) {
            foreach ($fm->souscriptions as $souscription) {
                $etudiants[] = $souscription->etudiant;
            }
        }
        if (isset($search)) {
            $etudiants = array_filter($etudiants, function ($etudiant) use ($search) {
                return stripos($etudiant->nom, $search) === 0 || stripos($etudiant->prenom, $search) === 0;
            });
        }
        $html = view('dashboard.certification.etudiant-search-list', compact('curr_formation', 'curr_module', 'etudiants'))->render();
        return Response::json(['html' => $html, 'success' => true]);

    }
}
