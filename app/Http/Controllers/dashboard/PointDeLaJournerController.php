<?php

namespace App\Http\Controllers\dashboard;

use App\Models\DetailsComptabiliter;
use App\Models\fondDeCaisse;
use App\Models\Ressource;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PointDeLaJournerController extends Controller
{
    public function index(Request $request)
    {

        $comptabilite = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
            ->with([
                'comptabilite',
                'comptabilite.etudiants',
                'comptabilite.souscription.formation_module.formation',
                'comptabilite.souscription.formation_module.module'
            ])
            ->where('insert_by', auth()->user()->id)
            ->where('isdelete', false)->get();

        $ComptabilitersommeTotale = 0;
        foreach ($comptabilite as $comp) {
            $ComptabilitersommeTotale = $comp->payer + $ComptabilitersommeTotale;
        }

        $depense = Ressource::with('formation')->where('isdelete', false)
            ->where('insert_by', auth()->user()->id)
            ->whereDate('created_at', date('Y-m-d'))->sum('prix');

        $fond = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', auth()->user()->id)->first();

        if (isset($_POST['btn-ajouter'])) {
            $verification = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', auth()->user()->id)->first();
            if ($verification) {
                notify()->error('Vous avez déja ajouter un fond de caisse pour cette journée', 'error');
                return redirect()->back();
            }

            $fondDecaisse = new FondDeCaisse();
            $fondDecaisse->fond_de_caisses = $request->somme;
            $fondDecaisse->save();

            notify()->success('Fond de caisse ajouter avec succes.', 'success');
            return redirect()->back();
        }

        $montantRestant = 0;

        if ($fond) {
            $montantRestant = $fond->fond_de_caisses + $ComptabilitersommeTotale - $depense;
        }

        if (isset($_POST['fermer-caisse'])) {
            $verification = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', auth()->user()->id)->first();
            if (!$verification) {
                notify()->error('Vous devez ajouter un fond de caisse pour cette journée', 'error');
                return redirect()->back();
            } else {
                $verification->totale_caisses = $montantRestant;
                $verification->fermer_caisses = true;
                $verification->save();
                notify()->success('Vous venez de cloturer votre journée.', 'success');
                return redirect()->back();
            }
        }

        $userName = User::find(auth()->user()->id);

        if (isset($_POST['print'])) {
            $pdf = PDF::loadView('pdf.fermerCaissePdf', compact('montantRestant', 'ComptabilitersommeTotale', 'depense', 'fond','userName'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('EtatCaisse.pdf');
        }



        return view('dashboard.point-de-la-journer.index', compact('montantRestant', 'ComptabilitersommeTotale', 'depense', 'fond'));
    }

    public function etatDelaCaisseAdmin(Request $request)
    {
        $montantRestant = 0;
        $ComptabilitersommeTotale = 0;
        $depense = 0;
        $fond = null;

        if (isset($_POST['btn-filter'])) {

            $idUser = $_POST['userID'];
            $comptabilite = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
                ->with([
                    'comptabilite',
                    'comptabilite.etudiants',
                    'comptabilite.souscription.formation_module.formation',
                    'comptabilite.souscription.formation_module.module'
                ])
                ->where('insert_by', $idUser)
                ->where('isdelete', false)->get();

            foreach ($comptabilite as $comp) {
                $ComptabilitersommeTotale = $comp->payer + $ComptabilitersommeTotale;
            }

            $depense = Ressource::with('formation')->where('isdelete', false)
                ->where('insert_by', $idUser)
                ->whereDate('created_at', date('Y-m-d'))->sum('prix');

            $fond = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', $idUser)->first();

            if ($fond) {
                $montantRestant = $fond->fond_de_caisses + $ComptabilitersommeTotale - $depense;
            }
        }

        if (isset($_POST['activer-caisse'])) {
            $idUser = $_POST['userID'];
            $userName = User::find($idUser);
           
            $verification = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', $idUser)->first();
            if (!$verification) {
                notify()->error('Vous devez ajouter un fond de caisse pour cette journée', 'error');
                return redirect()->back();
            } else {
                $verification->totale_caisses = $montantRestant;
                $verification->fermer_caisses = false;
                $verification->save();
                notify()->success('Vous venez de reouvrir la caisse l\'utilisateur ' . $userName->name, 'success');
                return redirect()->back();
            }
        }

        if (isset($_POST['print'])) {

            $idUser = $_POST['userID'];
            $comptabilite = DetailsComptabiliter::whereDate('created_at', date('Y-m-d'))
                ->with([
                    'comptabilite',
                    'comptabilite.etudiants',
                    'comptabilite.souscription.formation_module.formation',
                    'comptabilite.souscription.formation_module.module'
                ])
                ->where('insert_by', $idUser)
                ->where('isdelete', false)->get();

            foreach ($comptabilite as $comp) {
                $ComptabilitersommeTotale = $comp->payer + $ComptabilitersommeTotale;
            }

            $depense = Ressource::with('formation')->where('isdelete', false)
                ->where('insert_by', $idUser)
                ->whereDate('created_at', date('Y-m-d'))->sum('prix');

            $fond = FondDeCaisse::whereDate('created_at', Carbon::today())->where('insert_by', $idUser)->first();

            if ($fond) {
                $montantRestant = $fond->fond_de_caisses + $ComptabilitersommeTotale - $depense;
            }
            $userName = User::find($idUser);
            $pdf = PDF::loadView('pdf.fermerCaissePdf', compact('montantRestant', 'ComptabilitersommeTotale', 'depense', 'fond','userName'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('fondDeCaisse.pdf');
        }

        $permissionName = 'etat-caisse-utilisateur';

        $users = User::join('role_user', 'users.id', '=', 'role_user.user_id')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->join('role_has_permissions', 'roles.id', '=', 'role_has_permissions.role_id')
            ->join('permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
            ->where('permissions.name', $permissionName)
            ->select('users.*')
            ->get();

        return view('dashboard.point-de-la-journer.etatcaisseAdmin', compact('users', 'montantRestant', 'ComptabilitersommeTotale', 'depense', 'fond'));
    }
}
