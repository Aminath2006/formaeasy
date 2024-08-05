<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Contact;
use App\Models\Etudiant;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $allpersonnels = Personnel::with('user')->orderBy('id', 'desc')->get();
        $users = User::all();
        $personnels = [];
        foreach ($allpersonnels as $allpersonnel) {
            $personnels_id = $allpersonnel->id;
            foreach ($users as $user) {
                if ($user->id != $personnels_id) {
                    $personnels[] = $allpersonnel;
                }
            }
        }
        // dd($personnels);
        return view('dashboard.user.personnel.addAccount', compact('personnels'));
    }

    public function sendPersonnelData(Request $request)
    {
        $personnels = Personnel::withoutUser()->get();
        return response()->json(['personnels' => $personnels]);
    }


    public function search(Request $request)
    {
        if ($request->ajax()) {
            if ($request->type == 'personnel') {

                $personnels = Personnel::whereDoesntHave('user')
                    ->where(function ($query) use ($request) {
                        $query->where('nom', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('prenom', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('sexe', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('phone', 'LIKE', '%' . $request->search . '%');
                    })
                    ->get();
                $html = view('dashboard.user.personnel.search', compact('personnels'))->render();
            } elseif ($request->type == 'etudiant') {
                $etudiants = Etudiant::whereDoesntHave('user')
                    ->where(function ($query) use ($request) {
                        $query->where('nom', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('prenom', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('sexe', 'LIKE', '%' . $request->search . '%');
                    })
                    ->get();
                $html = view('dashboard.user.etudiant.search', compact('etudiants'))->render();
            }
            return response()->json(['html' => $html]);
        }
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function storePersonnel(Request $request)
    {
        $request->validate([
            'email' => 'required|unique:users|email|max:255',
            'type' => 'required|string',
            'personnel' => 'required|integer'
        ]);

        $etudiantId = null;
        $personnelId = null;

        if ($request->type === 'personnel') {
            $data = Personnel::findOrFail($request->personnel);
            $personnelId = $data->id;
        } elseif ($request->type === 'etudiant') {
            $data = Etudiant::findOrFail($request->personnel);
            $etudiantId = $data->id;
        } else {
            return redirect()->back()->withErrors(['type' => 'Invalid type specified']);
        }

        $password = $this->generateComplexPassword();
        $user_data = [
            'name' => $data->nom . ' ' . $data->prenom,
            'email' => $request->input('email'),
            'personnel_id' => $personnelId,
            'etudiant_id' => $etudiantId,
            'password' => Hash::make($password),
        ];

        $user = User::create($user_data);

        $account = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ];

        Mail::to($user->email)->send(new Contact($account));

        return redirect()->back()->with('success', 'Compte créé avec succès pour ' . $data->nom . ' ' . $data->prenom);
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
        ]);
        if ($request->type == 'personnel') {

            $data = Personnel::find($request->input('personnel'));;
        } elseif ($request->type == 'etudiant') {
            $data = Etudiant::findOrFail($request->input('personnel'));
        }
        $user = $data->user;

        $password = $this->generateComplexPassword();
        $user_new_data = [
            'email' => $request->input('email'),
            'password' => Hash::make($password),
        ];

        $user->update($user_new_data);

        $account = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ];

        Mail::to($user->email)->send(new Contact($account));

        return redirect()->back()->with('success', 'Informations du compte mises à jour avec succès.');
    }

    public function addform(Request $request)
    {

        if ($request->type == 'personnel') {
            $account = Personnel::findOrFail($request->id);
            $account->type = 'personnel';
        } elseif ($request->type == 'etudiant') {
            $account = Etudiant::findOrFail($request->id);
            $account->type = 'etudiant';
        }

        $html = view('dashboard.user.personnel.formaddAccount', compact('account'))->render();

        return response()->json(['html' => $html]);
    }

    public
    function editform(Request $request)
    {
        if ($request->type == 'personnel') {
            $account = Personnel::findOrFail($request->id);
            $account->type = 'personnel';
        } elseif ($request->type == 'etudiant') {
            $account = Etudiant::findOrFail($request->id);
            $account->type = 'etudiant';
        }

        $html = view('dashboard.user.personnel.formeditAccount', compact('account'))->render();

        return response()->json(['html' => $html]);
    }


    public
    function status(Request $request)
    {
        if ($request->type == 'personnel') {
            $request->validate([
                'personnel_id' => 'required|exists:personnels,id'
            ]);

            $personnel = Personnel::findOrFail($request->personnel_id);
            $user = $personnel->user;
        } elseif ($request->type == 'etudiant') {
            $request->validate([
                'etudiant_id' => 'required|exists:etudiants,id'
            ]);

            $etudiant = Etudiant::findOrFail($request->etudiant_id);
            $user = $etudiant->user;
        }


        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Utilisateur non trouvé.']);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json(['success' => true, 'is_active' => $user->is_active, 'message' => 'Statut du compte mis à jour avec succès.']);
    }


    private
    function generateComplexPassword()
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $specialCharacters = '!@#$%^&*()-_=+<>?';

        $allCharacters = $characters . $numbers . $specialCharacters;

        $password = $characters[random_int(0, strlen($characters) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $specialCharacters[random_int(0, strlen($specialCharacters) - 1)];

        for ($i = 3; $i < 10; $i++) {
            $password .= $allCharacters[random_int(0, strlen($allCharacters) - 1)];
        }

        return str_shuffle($password);
    }
    public function etudiantstore(): View
    {
        $alletudiants = Etudiant::with('user')->orderBy('id', 'desc')->get();
        $users = User::all();
        $etudiants = [];
        foreach ($alletudiants as $alletudiant) {
            $etudiant_id = $alletudiant->id;
            foreach ($users as $user) {
                if ($user->id != $etudiant_id) {
                    $etudiants[] = $alletudiant;
                }
            }
        }
        // dd($etudiants);
        return view('dashboard.user.etudiant.addAccount', compact('etudiants'));
    }

    public function show_user($id): View
    {
        // Récupérer le personnel par son ID
        $personnel = Personnel::with('user')->findOrFail($id);

        // Récupérer l'utilisateur associé au personnel
        $user = User::where('personnel_id', $personnel->id)->with('roles')->first();

        // Récupérer tous les rôles
        $roles = Role::all();
        $roles = Role::all();
        return view('dashboard.user.user_compte_detail', compact('personnel', 'user', 'roles'));
    }

    /**
     * Toggle the role for a user.
     *
     * @param Request $request
     * @param int $userId
     * @return \Illuminate\Http\JsonResponse
     */
   
    /**
     * Get the roles associated with a user.
     *
     * @param int $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRoles($userId)
    {
        $user = User::with('roles')->findOrFail($userId);
        return response()->json($user->roles);
    }
}
