<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Bulletins;
use App\Models\Formation;
use App\Models\FormationModule;
use App\Models\FormationModuleCours;
use App\Models\FormationModuleCoursPersonnel;
use App\Models\NoteEtudiant;
use App\Models\Plannification;
use App\Models\UE;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class BulletinController extends Controller
{
    public function index()
    {
        $bulletins = Bulletins::where('isdelete', false)->get();
        $formations = Formation::where('isdelete', false)->where('cloture', false)->get();
        $periodes = Plannification::where('isdelete', false)->get();
        return view('dashboard.bulletins.index', compact('bulletins', 'formations', 'periodes'));
    }

    public function create()
    {
        // Afficher le formulaire de création
        return view('dashboard.bulletins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'formations_id' => 'required|exists:formations,id',
            //'plannifications_id' => 'required|exists:plannifications,id',

        ]);

        $data = [
            'nom' => $request->input('nom'),
            'formations_id' => $request->input('formations_id'),
            //'plannifications_id' => $request->input('plannifications_id'),
            'critere_de_validation_formations_id' => $request->input('critere_de_validation_formations_id') ? true : false,
        ];


        Bulletins::create($data);


        notify()->success('Bulletin Ajouter Avec Succes');
        return redirect()->route('bulletins.index');
    }

    public function show($id)
    {
        $bulletin = Bulletins::findOrFail($id);
        return view('dashboard.bulletins.show', compact('bulletin'));
    }

    public function edit($id)
    {
        $bulletins = UE::where('bulletins_id', $id)->where('isdelete', false)->exists();
        if ($bulletins) {
            notify()->warning('Ce bulletin ne peut pas être modifié, il est associé à une UE.', 'Avertissement');
            return redirect()->back();
        }
        $bulletins = Bulletins::where('isdelete', false)->get();
        $formations = Formation::where('isdelete', false)
            ->where('cloture', false)
            ->get();
        $periodes = Plannification::where('isdelete', false)->get();
        $bulletin = Bulletins::findOrFail($id);
        return view('dashboard.bulletins.edit', compact('bulletin', 'formations', 'periodes', 'bulletins'));
    }

    public function update(Request $request, $id)
    {
        $bulletin = Bulletins::findOrFail($id);

        $request->validate([
            'nom' => 'required|string',
            'formations_id' => 'required|exists:formations,id',
            // 'plannifications_id' => 'required|exists:plannifications,id',
        ]);

        $data = [
            'nom' => $request->input('nom'),
            'formations_id' => $request->input('formations_id'),
            //'plannifications_id' => $request->input('plannifications_id'),
            'critere_de_validation_formations_id' => $request->input('critere_de_validation_formations_id') ? true : false,
        ];

        $bulletin->update($data);

        notify('success', 'Bulletin mis à jour avec succès.');
        return redirect()->route('bulletins.index');
    }

    public function destroy($id)
    {
        // Vérifier s'il existe des notes associées à ce bulletin
        $notes = NoteEtudiant::where('bulletins_id', $id)->exists();

        // Vérifier s'il existe des UE non supprimées associées à ce bulletin
        $bulletins = UE::where('bulletins_id', $id)->where('isdelete', false)->exists();

        // Si des notes ou des UE non supprimées sont associées, on empêche la suppression
        if ($notes || $bulletins) {
            notify()->warning('Ce bulletin ne peut être supprimé, il est associé à une UE ou une Note.', 'Avertissement');
            return redirect()->route('bulletins.index');
        }

        // Récupérer le bulletin à supprimer
        $bulletin = Bulletins::findOrFail($id);

        // Mettre à jour le statut 'isdelete' au lieu de supprimer définitivement
        $bulletin->isdelete = true;
        $bulletin->save();

        notify()->success('Bulletin supprimé avec succès', 'Suppression');
        return redirect()->route('bulletins.index');
    }

    public function ajaxBulletin($id)
    {
        $fmc = FormationModuleCoursPersonnel::with([
            'formation_module_cours.formation_module.formation',
            'formation_module_cours.formation_module.module',
            'formation_module_cours.cours'
        ])->find($id);

        if (!$fmc) {
            return Response::json(['success' => false, 'message' => 'Aucun bulletin disponible']);
        }

        $bulletins = Bulletins::where('formations_id', $fmc->formation_module_cours->formation_module->formation->id)->where('isdelete', 0)->get();

        return Response::json(['success' => true, 'bulletin' => $bulletins]);
    }

    public function ajaxBulletin2($id) {
        $fm = FormationModule::find($id);

        if (!$fm) {
            return Response::json(['success' => false, 'message' => 'Aucun bulletin disponible']);
        }

        $bulletins = Bulletins::where('formations_id', $fm->formation_id)->where('isdelete', 0)->get();

        return Response::json(['success' => true, 'bulletin' => $bulletins]);
    }


}
