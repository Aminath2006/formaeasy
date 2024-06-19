<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Module;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AjaxController extends Controller
{
    public function listeModule( Request $request)
    {
        $validateData = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'etudiants_id' => 'required|exists:etudiants,id',
        ]);
        $formationId = $request->input('formation_id');
        $etudiantId = $request->input('etudiants_id');

        $formation = Formation::findOrFail($formationId);
        $modules = $formation->modules;
        $donnees = Souscription::query()
            ->where('etudiants_id', $etudiantId)
            ->where('formation_id',$formationId)
            ->get();

        foreach ($modules as $module) {
            $module->existe = false;

            foreach ($donnees as $donne) {
                if ($donne->modules_id == $module->id) {
                    $module->existe = true;
                    break;
                }
            }
        }
            $html = view('dashboard.etudiant.listeModule', compact('modules'))->render();
            return Response::json(['html' => $html, 'success' => true, 'modules'=>$modules,'data'=>$donnees]);
    }

    public function addEtudiantModule( Request $request)
    {
       $validateData = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'modules_id' => 'required|exists:modules,id',
            'etudiants_id' => 'required|exists:etudiants,id',
        ]);
        $formationId = $request->input('formation_id');
        $moduleId = $request->input('modules_id');
        $etudiantId = $request->input('etudiants_id');
        $message='module ajoutée avec succes';
        $souscriptions = Souscription:: query()
            ->where('etudiants_id', $etudiantId)
            ->where('modules_id', $moduleId)
            ->where('formation_id',$formationId)
            ->get();
        $attacher=false;
        if ($souscriptions->count() > 0)
        {
            $souscriptions->each->delete();
            $message='module suprimé avec succes';
        }else{
            Souscription:: create($validateData);
            $attacher=true;
        }

        return Response::json(['message' => $message, 'attacher' => $attacher]);
    }

    public function getEtudiantModule($id)
    {
        $donnees = Souscription::query()
            ->where('etudiants_id', $id)
            ->orderByDesc('id')
            ->get();

        $donneesRegroupes=[];

        foreach ($donnees as $donnee) {
            $formationId = $donnee['formation_id'];
            if (!isset($donneesRegroupes[$formationId])) {
                $donneesRegroupes[$formationId] = [];
            }
            $donneesRegroupes[$formationId][] = $donnee;
        }



        $html = view('dashboard.etudiant.listeModuleEtudiant', compact('donneesRegroupes'))->render();
        return Response::json(['html' =>  $html, 'success' => true]);
    }

}
