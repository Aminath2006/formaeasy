<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\customize;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
        $logo= glob($storagePath . '/logo/logo.*')[0];
        $background = glob($storagePath . '/login_background/login-background.*')[0];

        return view('dashboard.customize.index',  compact('logo', 'background'));
    }

    public function customize(Request $request)
    {
//        $customize = Customize::findorfail('1');
        $storagePath = storage_path('app/public/customize');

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

        return redirect()->back()->with('success', 'Images Uploaded Successfully');
    }
}
