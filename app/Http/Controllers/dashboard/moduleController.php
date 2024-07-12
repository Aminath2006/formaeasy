<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cours;
use App\Models\Module;
use App\Models\Formation;
use App\Models\PayerParTranche;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class moduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::all();
        return view('dashboard.module.index', compact('modules'));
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
            'nom' => 'required',
            'description' => 'required',
            'prix' => 'required|numeric',
        ]);

         $module = Module::create([
             'nom' => $request->nom,
             'description'=>$request->description,
             'prix'=>$request->prix
         ]);

        if ($request->tranches[0]['montant'] !== null ) {
            foreach ($request->tranches as $key => $trancheData) {
                $tranche = new PayerParTranche();
                $tranche->montant = $trancheData['montant'];
                $tranche->date_prevue = $trancheData['date'];
                $tranche->numero = $key+1;
                $tranche->nom = 'tranche '.$key+1;
                $tranche->modules_id = $module->id;
                $tranche->save();
            }
        }

        return redirect()->route('modules.index')
                        ->with('success', 'Module created successfully.');
    }

     /**
     * Display the specified resource.
     */
    public function show(Module $module)
    {
        $formations = Formation::all();

        return view('dashboard.module.show', compact('module', 'formations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        $modules = Module::All();
        $payerParTranche = PayerParTranche::query()->where('modules_id',  $module->id)->get();
        $payerParTrancheExiste = false;
        if (sizeof($payerParTranche) > 0)
        {
            $payerParTrancheExiste= true;
        }

        return view('dashboard.module.edit', compact('module', 'modules', 'payerParTranche','payerParTrancheExiste'));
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
            'description'=>$request->description,
            'prix'=>$request->prix]);

        PayerParTranche::query()->where('modules_id', $module->id)->delete();
        if (isset($request->tranches))
        {
            if ($request->tranches[0]['montant'] !== null ) {
                foreach ($request->tranches as $key => $trancheData) {
                    $tranche = new PayerParTranche();
                    $tranche->montant = $trancheData['montant'];
                    $tranche->date_prevue = $trancheData['date'];
                    $tranche->numero = $key+1;
                    $tranche->nom = 'tranche '.$key+1;
                    $tranche->modules_id = $module->id;
                    $tranche->save();
                }
            }
        }


        return redirect()->route('modules.index')->with('success', 'Module updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()->route('modules.index')->with('success', 'Module deleted successfully.');
    }

}
