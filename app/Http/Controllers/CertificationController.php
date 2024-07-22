<?php

namespace App\Http\Controllers;

use App\Models\customize;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    public function index()
    {
        $formations = Formation::where('cloture', 0)->get();
        return view('dashboard.certification.index', compact('formations'));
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
        if ($request['module-select'] === null) {
            $modules = $curr_formation->modules;
        } else {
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
        }
        return view('dashboard.certification.index', compact('formations', 'curr_formation', 'modules', 'cours', 'curr_module', 'etudiants'));

    }

    public function generate(Request $request)
    {
        $formation = Formation::findOrFail($request['formation']);
        $module = Module::findOrFail($request['module']);
        $etudiant = Etudiant::findOrFail($request['etudiant']);
        $appName = customize::all()->last();
        $appName = $appName->appName;
         $pdf = PDF::loadView('pdf.certificat', compact('formation', 'module', 'etudiant','appName'))
            ->setPaper('A4', 'landscape');
        return $pdf->download('certificat.pdf');

    }
}
