<?php

namespace App\Http\Controllers\dashboard;

use App\Models\User;
use App\Models\Cours;
use App\Models\Formation;
use App\Models\Personnel;
use Illuminate\Http\Request;
use App\Models\PersonnelInfo;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\FormationModuleCoursPersonnel;

class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::all();
        return view('dashboard.personnel.index', compact('personnels'));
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
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation du fichier photo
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
        $formations = Formation::where('cloture', 0)->get();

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
        $personnels = Personnel::all();
        return view('dashboard.personnel.edit', compact('personnel', 'personnels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personnel $personnel)
    {

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:1',
            'phone' => 'required|string|max:15',
            'adresse' => 'required|string|max:255',
        ]);

        $personnel->update($request->all());
        notify()->success('Personnel modifié avec succès.', 'Succès');

        return redirect()->route('personnels.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personnel $personnel)
    {
        $personnel->delete();
        notify()->warning('Personnel supprimé.', 'Suppression');

        return redirect()->route('personnels.index');
    }
}
