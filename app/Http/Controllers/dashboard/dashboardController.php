<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Http\Controllers\Controller;
use http\Env\Request;

class dashboardController extends Controller
{
    public function index () {

        $formationCount = Formation::count();
        $moduleCount = Module::count();
        $inscritCount = Etudiant::count();
        $coursCount = Cours::count();
        return view('dashboard.index', compact('formationCount', 'moduleCount', 'inscritCount', 'coursCount'));
    }

    public function create_customization()
    {
        return view('dashboard.customize.index');
    }

    public function customize(Request $request)
    {
        if ($request->hasFile('logo')) {
            $imagePath = $request->file('logo');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs('public/customize', $name);
            $logo = $name;
        }

        if ($request->hasFile('login-background')) {
            $imagePath = $request->file('loging-background');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs('public/customize', $name);
            $login_background = $name;
        }

        return redirect()->back()->with('success', 'Image Uploaded Successfully');
    }
}
