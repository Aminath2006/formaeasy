<?php

namespace App\Http\Controllers\dashboard;

use Carbon\Carbon;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Customize;
use App\Models\Formation;
use App\Models\Description;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\FormationModuleCoursPersonnel;

class DashboardController extends Controller
{
    public function index()
    {

        $formationCount = Formation::where('isdelete', false)
            ->where('cloture', 0)
            ->count();
        $moduleCount = Module::where('isdelete', false)->count();
        $inscritCount = Etudiant::where('isdelete', false)->count();
        $coursCount = Cours::where('isdelete', false)->count();

        $formationCountEnseignant = Formation::whereHas('formation_module.formationModuleCours', function ($query) {
            $query->whereHas('formation_module_cours_personnel', function ($query) {
                $query->where('personnels_id', Auth::user()->personnel_id);
            });
        })
            ->where('isdelete', false)
            ->where('cloture', 0)
            ->count();

        // Compter les modules pour l'utilisateur connecté
        $moduleCountEnseignant = Module::whereHas('formation_module.formationModuleCours', function ($query) {
            $query->whereHas('formation_module_cours_personnel', function ($query) {
                $query->where('personnels_id', Auth::user()->personnel_id);
            });
        })
            ->where('isdelete', false)
            ->count();

        // Compter les cours pour l'utilisateur connecté
        $coursCountEnseignant = Cours::whereHas('formationModules.formationModuleCours', function ($query) {
            $query->whereHas('formation_module_cours_personnel', function ($query) {
                $query->where('personnels_id', Auth::user()->personnel_id);
            });
        })
            ->where('isdelete', false)
            ->count();
        return view('dashboard.index', compact('formationCount', 'moduleCount', 'inscritCount', 'coursCount', 'formationCountEnseignant', 'moduleCountEnseignant', 'coursCountEnseignant'));
    }

    public function create_customization()
    {
        $storagePath = storage_path('app/public/customize');

        $descriptions = Description::all();
        $customize = Customize::all()->last();
        if (!isset($customize)) {
            $siteName = 'Aucun nom choisi';
            $prixPH = 0;
        } else {
            $siteName = $customize->appName;
            $prixPH = $customize->prix_par_heure;
        }
        $logo = glob($storagePath . '/logo/logo.*')[0];
        $background = glob($storagePath . '/login_background/login-background.*')[0];


        return view('dashboard.customize.index', compact('logo', 'background', 'descriptions', 'siteName', 'customize', 'prixPH'));
    }

    public function customize(Request $request)
    {

        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'login-background' => 'nullable|image|mimes:jpg|max:2048',
        ], [
            'logo.image' => 'Le fichier du logo doit être une image valide.',
            'logo.mimes' => 'Le logo doit être un fichier de type :values.',
            'logo.max' => 'Le fichier du logo ne doit pas dépasser :max Ko.',

            'login-background.image' => 'Le fichier d\'arrière-plan de connexion doit être une image valide (jpg).',
            'login-background.mimes' => 'L\'arrière-plan de connexion doit être un fichier de type :values.',
            'login-background.max' => 'Le fichier d\'arrière-plan de connexion ne doit pas dépasser :max Ko.',
        ]);

        //        $customize = Customize::findorfail('1');
        $storagePath = storage_path('app/public/customize');
        $customize = Customize::all()->last();
        if (!isset($customize)) {
            $customize = new Customize();
        }

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo');
            $extension = $logoPath->getClientOriginalExtension();
            $newLogoName = 'logo.' . $extension;

            $storagePath = storage_path('app/public/customize');

            // Parcourir le dossier pour trouver l'ancien logo
            $logoFiles = glob($storagePath . '/logo/logo.*');
            if (!empty($logoFiles)) {
                $oldLogoPath = $logoFiles[0];
                $date = date('Y_m_d_h_m_s');
                $oldLogoExtension = pathinfo($oldLogoPath, PATHINFO_EXTENSION);
                $oldLogoName = 'logo_' . $date . '.' . $oldLogoExtension;

                // Renommer l'ancien logo
                rename($oldLogoPath, $storagePath . '/logo/' . $oldLogoName);
            }
            $customize->logo = 'logo.' . $extension;

            // Stocker le nouveau logo avec le nom `logo.extension`
            $logoPath->storeAs('public/customize/logo', $newLogoName);
            $logoPath->storeAs('public/dashboard/images/favicon.ico', $newLogoName);
            $logo = $newLogoName;
            //            $customize->logo = $logo;
        }

        // Traitement du login-background
        if ($request->hasFile('login-background')) {
            $backgroundPath = $request->file('login-background');
            $extension = $backgroundPath->getClientOriginalExtension();
            $newBackgroundName = 'login-background.' . $extension;

            // Parcourir le dossier pour trouver l'ancien login-background
            $backgroundFiles = glob($storagePath . '/login_background/login-background.*');
            if (!empty($backgroundFiles)) {
                $oldBackgroundPath = $backgroundFiles[0];
                $date = date('Y_m_d_h_m_s');
                $oldBackgroundExtension = pathinfo($oldBackgroundPath, PATHINFO_EXTENSION);
                $oldBackgroundName = 'login-background_' . $date . '.' . $oldBackgroundExtension;

                // Renommer l'ancien login-background
                rename($oldBackgroundPath, $storagePath . '/login_background/' . $oldBackgroundName);
            }

            $customize->login_background = 'login_background.' . $extension;


            // Stocker le nouveau login-background avec le nom `login-background.extension`
            $backgroundPath->storeAs('public/customize/login_background', $newBackgroundName);

            $login_background = $newBackgroundName;
            //            $customize->login_background =  $login_background;

            // Chemin absolu vers le fichier source dans storage/app
            $sourceFilePath = storage_path('app/public/customize/login_background/login-background.' . $extension);

            // Chemin absolu vers le fichier de destination dans public
            $destinationFilePath = public_path('/dashboard/images/auth-bg.jpg');

            copy($sourceFilePath, $destinationFilePath);
        }

        $customize->save();
        notify()->success('Images Uploaded Successfully', 'Succès');

        return redirect()->back();
    }

    public function create_descriptions_customization()
    {
        return view('dashboard.customize.descriptions');
    }

    public function customize_descriptions(Request $request)
    {
        $validatedData = $request->validate([
            'description' => 'min:30',
        ]);


        Description::updateOrCreate(['id' => $request->input('id')], $validatedData);

        notify()->success('Description Changed Successfully', 'Succès');

        return redirect()->back();
    }

    public function create_name_customization()
    {
        return view('dashboard.customize.name');
    }

    public function customize_name(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
        ]);

        $customize = Customize::all()->last();
        if (!isset($customize)) {
            $customize = new Customize();
        }
        $customize->appName = $request['site_name'];
        $customize->save();
        notify()->success('Nom du site mis à jour avec succès', 'Succès');

        return redirect()->back();
    }


    public function signature_cachet(Request $request)
    {

        $request->validate([
            'seal' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'seal.image' => 'Le fichier pour le sceau doit être une image valide.',
            'seal.mimes' => 'Le sceau doit être un fichier de type :values.',
            'seal.max' => 'Le fichier pour le sceau ne doit pas dépasser :max Ko.',

            'signature.image' => 'Le fichier pour la signature doit être une image valide.',
            'signature.mimes' => 'La signature doit être un fichier de type :values.',
            'signature.max' => 'Le fichier pour la signature ne doit pas dépasser :max Ko.',
        ]);

        $customize = Customize::latest()->first() ?? new Customize();
        // Gestion du téléchargement du fichier photo
        if ($request->hasFile('seal')) {
            $cachet = $request->file('seal');
            $nom_fichier = time() . '_' . $cachet->getClientOriginalName();
            $chemin = $cachet->storeAs('public/customize', $nom_fichier); // Stockage du fichier dans le dossier public/etudiants
            $customize->cachet = $nom_fichier; // Enregistrement du nom du fichier dans la base de données
        }



        if ($request->hasFile('signature')) {
            $signature = $request->file('signature');
            $nom_fichier = time() . '_' . $signature->getClientOriginalName();
            $chemin = $signature->storeAs('public/customize', $nom_fichier); // Stockage du fichier dans le dossier public/etudiants
            $customize->signature = $nom_fichier; // Enregistrement du nom du fichier dans la base de données
        }

        $customize->save();
        if ($customize) {
            notify()->success('Signature Cachet mise à jour avec succès', 'Succès');
            return redirect()->back();
        }
        notify()->error('Erreur lors de la mise à jour', 'Error');
        return redirect()->back();
    }


    public function prix_par_heure(Request $request)
    {
        $request->validate([
            'prix_par_heure' => 'required|numeric|min:1',
        ]);
        $customize = Customize::all()->last();
        if (!isset($customize)) {
            $customize = new Customize();
        }
        $customize->prix_par_heure = $request->prix_par_heure;
        $customize->save();
        notify()->success('Prix Par Heure Modifier Avec Success', 'Succès');

        return redirect()->back();
    }
}
