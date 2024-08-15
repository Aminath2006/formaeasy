<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Formation;
use App\Models\PayerParTranche;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class moduleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ajouter-module')->only(['create', 'store', 'index', 'show']);
        $this->middleware('permission:modifier-module')->only(['edit', 'update']);
        $this->middleware('permission:supprimer-module')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::with('formation_module.formationModuleCours.cours')->paginate(5);
        // dd($modules);
        $q = null ;
        if (isset($_GET['sort'])) {
            $q = $_GET['search'];
            $modules = Module::with('formation_module.formationModuleCours.cours')->where('nom', 'LIKE', '%' . $q . '%')->paginate(8);

        }
        if (isset($_GEt['reset'])) {
            $_GEt['search']=null;
            return redirect()->route('module.index');
        }
        if (isset($_GET['print'])) {
            $q = $_GET['search'];
            $modules = Module::with('formation_module.formationModuleCours.cours')->where('nom', 'LIKE', '%' . $q . '%')->paginate(8);
            $pdf = PDF::loadView('pdf.moduleList', compact('modules', 'q'))
                ->setPaper('A4');
            return $pdf->download('ListeModules.pdf');
        }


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
            'nom' => 'required|string|max:255|unique:modules,nom',
            'description' => 'required',
            'prix' => 'required|numeric',
        ]);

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
        $formations = Formation::where('cloture', 0)->get();

        return view('dashboard.module.show', compact('module', 'formations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        $modules = Module::All();
        $payerParTranche = PayerParTranche::query()->where('modules_id', $module->id)->get();
        $payerParTrancheExiste = false;
        if (sizeof($payerParTranche) > 0) {
            $payerParTrancheExiste = true;
        }

        return view('dashboard.module.edit', compact('module', 'modules', 'payerParTranche', 'payerParTrancheExiste'));
    }

    /*je*
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric',

        ]);

        $module->update(['nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix]);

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

        notify()->success('Module updated successfully.', 'Erreur');

        return redirect()->route('modules.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $module->delete();
        notify()->warning('Module deleted successfully.', 'Suppression');

        return redirect()->route('modules.index');
    }

}
