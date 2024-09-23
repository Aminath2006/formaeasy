<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\Module;
use App\Models\PayerParTranche;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ModuleController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::with('formation_module.formationModuleCours.cours');
        // dd($modules);
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $modules = Module::with('formation_module.formationModuleCours.cours')->where('nom', 'LIKE', '%' . $q . '%');

        }
        if (isset($_GEt['reset'])) {
            $_GEt['search'] = null;
            return redirect()->route('module.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $modules = Module::with('formation_module.formationModuleCours.cours')->where('isdelete', false)->where('nom', 'LIKE', '%' . $q . '%')->get();
            $pdf = PDF::loadView('pdf.moduleList', compact('modules', 'q'))
                ->setPaper('A4');
            return $pdf->download('ListeModules.pdf');
        }

        $modules = $modules->where('isdelete', false)->paginate(10);


        return view('dashboard.module.index', compact('modules', 'q'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable',
            'prix' => 'required|numeric',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',

            'prix.required' => 'le prix est obligatoire.',
            'prix.numeric' => 'le prix doit être un nombre.',
        ]);
        $modules = Module::where('nom', trim($request->nom))->where('isdelete', false)->where('prix', trim($request->prix))->first();
        if ($modules) {
            notify()->error('Un module avec le même nom et prix existe déjà');
            return back();
        }
        $module = Module::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix
        ]);

        if ($request->tranches[0]['montant'] !== null) {
            foreach ($request->tranches as $key => $trancheData) {
                $tranche = new PayerParTranche();
                $tranche->montant = $trancheData['montant'];
                $tranche->date_prevue = $trancheData['date'];
                $tranche->numero = $key + 1;
                $tranche->nom = 'tranche ' . $key + 1;
                $tranche->modules_id = $module->id;
                $tranche->save();
            }
        }
        notify()->success('Module created successfully.', 'Succès');

        return redirect()->route('modules.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Module $module)
    {
        $formations = Formation::where('cloture', true)->where('isdelete', false)->get();

        return view('dashboard.module.show', compact('module', 'formations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        $modules = Module::with('formation_module.formationModuleCours.cours');
        $payerParTranche = PayerParTranche::query()->where('modules_id', $module->id)->get();
        $payerParTrancheExiste = false;
        if (sizeof($payerParTranche) > 0) {
            $payerParTrancheExiste = true;
        }
        $q = null;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $modules = Module::with('formation_module.formationModuleCours.cours')->where('nom', 'LIKE', '%' . $q . '%');

        }
        if (isset($_GEt['reset'])) {
            $_GEt['search'] = null;
            return redirect()->route('module.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $modules = Module::with('formation_module.formationModuleCours.cours')->where('isdelete', false)->where('nom', 'LIKE', '%' . $q . '%')->get();
            $pdf = PDF::loadView('pdf.moduleList', compact('modules', 'q'))
                ->setPaper('A4');
            return $pdf->download('ListeModules.pdf');
        }

        $modules = $modules->where('isdelete', false)->paginate(10);

        return view('dashboard.module.edit', compact('module', 'modules', 'payerParTranche', 'payerParTrancheExiste', 'q'));
    }

    /*je*
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric',

        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',

            'prix.required' => 'le prix est obligatoire.',
            'prix.numeric' => 'le prix doit être un nombre.',
        ]);

        $moduleExistant = Module::where('nom', trim($request->nom))
            ->where('isdelete', false)
            ->where('prix', $request->prix)
            ->first();

        // Vérifier si un module similaire existe et s'assurer qu'il est différent du module actuel
        if ($moduleExistant && $moduleExistant->id != $module->id) {
            notify()->error('Un module avec le même nom et prix existe déjà.');
            return back()->withInput(); // Garder les données saisies en cas d'erreur
        }

        $formation_module = FormationModule::where('module_id', $module->id)->where('isdelete', false)->first();
        if ($formation_module) {
            notify()->error('Ce module ne peut pas être modifié car il est déjà relié à une formation.');
            return back();
        }

        $module->update([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix
        ]);

        PayerParTranche::query()->where('modules_id', $module->id)->delete();
        if (isset($request->tranches)) {
            if ($request->tranches[0]['montant'] !== null) {
                foreach ($request->tranches as $key => $trancheData) {
                    $tranche = new PayerParTranche();
                    $tranche->montant = $trancheData['montant'];
                    $tranche->date_prevue = $trancheData['date'];
                    $tranche->numero = $key + 1;
                    $tranche->nom = 'tranche ' . $key + 1;
                    $tranche->modules_id = $module->id;
                    $tranche->save();
                }
            }
        }

        notify()->success('Module mise à jour avec succès', 'Succès');

        return redirect()->route('modules.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $formation_module = FormationModule::where('module_id', $module->id)->where('isdelete', false)->first();

        if (!$formation_module) {
            $module->isdelete = true;
            $module->save();
            notify()->success('Module Supprimer avec succès', 'Succès');
            return redirect()->route('modules.index');
        }

        notify()->error('Ce module est déja relié a une formation', 'Erreur');

        return redirect()->route('modules.index');
    }

    public function courmodulePdf()
    {

    }

}
