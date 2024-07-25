<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\customize;
use App\Models\Formation;
use App\Models\Personnel;
use App\Models\description;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class dashboardController extends Controller
{
    public function index()
    {

        $formationCount = Formation::count();
        $moduleCount = Module::count();
        $inscritCount = Etudiant::count();
        $coursCount = Cours::count();
        return view('dashboard.index', compact('formationCount', 'moduleCount', 'inscritCount', 'coursCount'));
    }

    public function create_customization()
    {
        $storagePath = storage_path('app/public/customize');

        $descriptions = description::all();
        $customize = customize::all()->last();
        if (!isset($customize)) {
            $siteName = 'Aucun nom choisi';
        } else {
            $siteName = $customize->appName;
        }
        $logo = glob($storagePath . '/logo/logo.*')[0];
        $background = glob($storagePath . '/login_background/login-background.*')[0];

        return view('dashboard.customize.index', compact('logo', 'background', 'descriptions', 'siteName', 'customize'));
    }

    public function customize(Request $request)
    {
        //        $customize = Customize::findorfail('1');
        $storagePath = storage_path('app/public/customize');
        $customize = customize::all()->last();
        if (!isset($customize)) {
            $customize = new customize();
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

        return redirect()->back()->with('success', 'Images Uploaded Successfully');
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


        description::updateOrCreate(['id' => $request->input('id')], $validatedData);


        return redirect()->back()->with('success', 'Description Changed Successfully');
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

        $customize = customize::all()->last();
        if (!isset($customize)) {
            $customize = new customize();
        }
        $customize->appName = $request['site_name'];
        $customize->save();
        return redirect()->back()->with('success', 'Nom du site mis à jour avec succès');
    }

    protected function setEnv($key, $value)
    {
        $path = base_path('.env');

        if (file_exists($path)) {
            file_put_contents(
                $path,
                str_replace(
                    $key . '=' . env($key),
                    $key . '=' . $value,
                    file_get_contents($path)
                )
            );

            // Recharger les variables d'environnement
            Artisan::call('config:clear');
            Artisan::call('config:cache');
        }
    }

    public function signature_cachet(Request $request)
    {
        $storagePath = storage_path('app/public/customize');
        $customize = customize::all()->last();
        if (!isset($customize)) {
            $customize = new customize();
        }

        if ($request->hasFile('cachet')) {
            $logoPath = $request->file('cachet');
            $extension = $logoPath->getClientOriginalExtension();
            $newLogoName = 'cachet.' . $extension;

            $storagePath = storage_path('app/public/customize');

            // Parcourir le dossier pour trouver l'ancien logo
            $logoFiles = glob($storagePath . '/cachet/logo.*');
            if (!empty($logoFiles)) {
                $oldLogoPath = $logoFiles[0];
                $date = date('Y_m_d_h_m_s');
                $oldLogoExtension = pathinfo($oldLogoPath, PATHINFO_EXTENSION);
                $oldLogoName = 'cachet_' . $date . '.' . $oldLogoExtension;

                // Renommer l'ancien logo
                rename($oldLogoPath, $storagePath . '/cachet/' . $oldLogoName);
            }
            $customize->logo = 'cachet.' . $extension;

            // Stocker le nouveau logo avec le nom `logo.extension`
            $logoPath->storeAs('public/customize/cachet', $newLogoName);
            $logo = $newLogoName;
            //            $customize->logo = $logo;
        }

        // Traitement du login-background
        if ($request->hasFile('signature')) {
            $backgroundPath = $request->file('signature');
            $extension = $backgroundPath->getClientOriginalExtension();
            $newBackgroundName = 'signature.' . $extension;

            // Parcourir le dossier pour trouver l'ancien signature
            $backgroundFiles = glob($storagePath . '/signature/signature.*');
            if (!empty($backgroundFiles)) {
                $oldBackgroundPath = $backgroundFiles[0];
                $date = date('Y_m_d_h_m_s');
                $oldBackgroundExtension = pathinfo($oldBackgroundPath, PATHINFO_EXTENSION);
                $oldBackgroundName = 'signature_' . $date . '.' . $oldBackgroundExtension;

                // Renommer l'ancien signature
                rename($oldBackgroundPath, $storagePath . '/signature/' . $oldBackgroundName);
            }

            $customize->signature = 'signature.' . $extension;


            // Stocker le nouveau signature avec le nom `signature.extension`
            $backgroundPath->storeAs('public/customize/signature', $newBackgroundName);

            $signature = $newBackgroundName;
            //            $customize->signature =  $signature;

            // Chemin absolu vers le fichier source dans storage/app
            $sourceFilePath = storage_path('app/public/customize/signature/signature.' . $extension);

            // Chemin absolu vers le fichier de destination dans public
            $destinationFilePath = public_path('/dashboard/images/auth-bg.jpg');

            copy($sourceFilePath, $destinationFilePath);
        }

        $customize->save();

        return redirect()->back()->with('success', 'Images Uploaded Successfully');
    }
}
