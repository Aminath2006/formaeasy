<?php

namespace App\Http\Controllers\dashboard;

use App\Models\User;
use App\Models\Formation;
use App\Models\Personnel;
use Illuminate\Http\Request;
use App\Models\PersonnelInfo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\FormationModuleCoursPersonnel;

class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::where('isdelete', false)->where('peut_donner_cours', false);
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $personnels = $personnels->where(function ($query) use ($q) {
                $query->where('nom', 'LIKE', '%' . $q . '%')
                    ->orWhere('prenom', 'LIKE', '%' . $q . '%');
            });
        }
        if (isset($_GET['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('personnels.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $personnels = Personnel::where('nom', 'LIKE', '%' . $q . '%')->orWhere('prenom', 'LIKE', '%' . $q . '%')->paginate(10);
            $pdf = PDF::loadView('pdf.personnelList', compact('personnels', 'q'))
                ->setPaper('A4');
            return $pdf->download('ListePersonnel.pdf');
        }
        $personnels = $personnels->paginate(10);
        return view('dashboard.personnel.index', compact('personnels', 'q'));
    }

    public function cours_personnel()
    {
        $personnelsQuery = Personnel::where('isdelete', false)->where('peut_donner_cours', true);
        $personnels = $personnelsQuery;
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $personnels = $personnelsQuery->where(function ($query) use ($q) {
                $query->where('nom', 'LIKE', '%' . $q . '%')
                    ->orWhere('prenom', 'LIKE', '%' . $q . '%');
            });
        }
        if (isset($_GET['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('cours.personnel');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $personnels = Personnel::where('isdelete', false)
                ->where('peut_donner_cours', true)
                ->where('nom', 'LIKE', '%' . $q . '%')
                ->orWhere('prenom', 'LIKE', '%' . $q . '%')
                ->paginate(10);
            $pdf = PDF::loadView('pdf.personnelList', compact('personnels', 'q'))
                ->setPaper('A4');
            return $pdf->download('ListePersonnel.pdf');
        }
        $personnels = $personnels->paginate(10);
        return view('dashboard.personnel.coursPersonnel', compact('personnels', 'q'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'adresse' => 'nullable|string|max:1000',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'peut_donner_cours' => 'required|string',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'prenom.required' => 'Le prénom est obligatoire.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

            'sexe.required' => 'Le sexe est obligatoire.',
            'sexe.string' => 'Le sexe doit être une chaîne de caractères.',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 15 caractères.',

            'adresse.string' => "L'adresse doit être une chaîne de caractères.",
            'adresse.max' => "L'adresse ne peut pas dépasser 1000 caractères.",

            'photo.required' => 'La photo est obligatoire.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format : jpeg, png, jpg ou gif.',
            'photo.max' => 'La photo ne peut pas dépasser 2 Mo.',

            'peut_donner_cours.required' => 'Répondez par Oui ou par Non.',
        ]);

        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs('public/enseignants', $name);
            $validatedData['photo'] = $name;
        }

        Personnel::create($validatedData);
        notify()->success('Personnel ajouté avec succès.', 'Succès');

        return redirect()->route('personnels.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Personnel $personnel)
    {
        // Récupérer toutes les formations
        $formations = Formation::where('cloture', 0)->where('isdelete', false)->get();

        // Récupérer les informations du personnel depuis la vue
        $personnelInfos = PersonnelInfo::where('personnel_id', $personnel->id)->get();

        // Structurer les données par formation et module
        $groupedInfos = $personnelInfos->groupBy('formation_nom')->map(function ($formationGroup) {
            return $formationGroup->groupBy('module_nom');
        });

        return view('dashboard.personnel.show', compact('personnel', 'formations', 'groupedInfos'));
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personnel $personnel)
    {
        $personnels = Personnel::where('isdelete', false)->where('peut_donner_cours', false);

        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $personnels = $personnels->where(function ($query) use ($q) {
                $query->where('nom', 'LIKE', '%' . $q . '%')
                    ->orWhere('prenom', 'LIKE', '%' . $q . '%');
            });
        }
        if (isset($_GEt['reset'])) {
            $_GET['search'] = null;
            return redirect()->route('personnels.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $personnels = $personnels->where(function ($query) use ($q) {
                $query->where('nom', 'LIKE', '%' . $q . '%')
                    ->orWhere('prenom', 'LIKE', '%' . $q . '%');
            });
            $pdf = PDF::loadView('pdf.personnelList', compact('personnels', 'q'))
                ->setPaper('A4');
            return $pdf->download('ListePersonnel.pdf');
        }
        $personnels = $personnels->paginate(10);

        return view('dashboard.personnel.edit', compact('personnel', 'personnels', 'q'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personnel $personnel)
    {

        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'adresse' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'peut_donner_cours' => 'required|string',

        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'prenom.required' => 'Le prénom est obligatoire.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

            'sexe.required' => 'Le sexe est obligatoire.',
            'sexe.string' => 'Le sexe doit être une chaîne de caractères.',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 15 caractères.',

            'adresse.string' => "L'adresse doit être une chaîne de caractères.",
            'adresse.max' => "L'adresse ne peut pas dépasser 1000 caractères.",

            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format : jpeg, png, jpg ou gif.',
            'photo.max' => 'La photo ne peut pas dépasser 2 Mo.',

            'peut_donner_cours.required' => 'Répondez par Oui ou par Non.',
        ]);


        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs('public/enseignants', $name);
            $validatedData['photo'] = $name;
        }

        $personnel->update($validatedData);
        notify()->success('Personnel modifié avec succès.', 'Succès');

        return redirect()->route('personnels.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personnel $personnel)
    {
        $formation_module_cours_personnel = FormationModuleCoursPersonnel::Where('personnels_id', $personnel->id)->get();
        if ($formation_module_cours_personnel->isNotEmpty()) {
            notify()->error('Ce Personnel ne peut pas être supprimé.', 'Suppression');
        } else {
            $personnel->isdelete = true;
            $personnel->save();
            $user = User::where('personnel_id', $personnel->id)->first();
            if ($personnel->isdelete && $user) {
                $user->is_active = false;
                $user->save();
            }

            notify()->success('Personnel supprimé avec succe.', 'Suppression');
        }

        return redirect()->route('personnels.index');
    }

    public function pdf()
    {

        // Générer le PDF
        $pdf = PDF::loadView('pdf.epreuveList', compact(''))
            ->setPaper('A4');

        return $pdf->download('ListeEpreuve.pdf');
    }

    public function mesCours()
    {
        $formation_module_cours_personnels = FormationModuleCoursPersonnel::with(['formation_module_cours.formation_module.module', 'formation_module_cours.formation_module.formation', 'formation_module_cours.cours'])
        ->where('personnels_id', Auth::user()->personnel_id)
        ->where('isdelete', false) // Ajout de la condition ici
            ->where('cloture', 0)
            ->get();

        $mesCours = [];
        foreach ($formation_module_cours_personnels as $fmc_personnel) {
            $fmc = $fmc_personnel->formation_module_cours;
            $coursName = $fmc->cours->nom;
            $moduleName = $fmc->formation_module->module->nom;
            $formationName = $fmc->formation_module->formation->nom;
            $mesCours[] = [
                'nomCours' => $coursName,
                'nomModule' => $moduleName,
                'nomFormation' => $formationName,
            ];
        }

        return view('dashboard.personnel.mesCours', compact('mesCours'));

    }
}
