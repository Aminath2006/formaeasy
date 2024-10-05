<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\dashboard\Controller;
use App\Mail\Contact;
use App\Models\Etudiant;
use App\Models\Personnel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\MailionException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $personnels = Personnel::doesntHave('user')->where('isdelete', false)->get();
        // dd($personnels);
        return view('dashboard.user.personnel.addAccount', compact('personnels'));
    }

    public function search(Request $request)
    {
        if ($request->ajax()) {
            if ($request->type == 'personnel') {
                $personnels = Personnel::whereDoesntHave('user')
                    ->where(function ($query) use ($request) {
                        $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $request->search . '%')
                            ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $request->search . '%');
                    })
                    ->get();

                $html = view('dashboard.user.personnel.search', compact('personnels'))->render();
            } elseif ($request->type == 'etudiant') {
                $etudiants = Etudiant::whereDoesntHave('user')
                    ->where(function ($query) use ($request) {
                        $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $request->search . '%')
                            ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $request->search . '%');
                    })
                    ->get();

                $html = view('dashboard.user.etudiant.search', compact('etudiants'))->render();
            }

            return response()->json(['html' => $html]);
        }
    }

    public function sendPersonnelData(Request $request)
    {
        $personnels = Personnel::withoutUser()->where('isdelete', false)->get();
        return response()->json(['personnels' => $personnels]);
    }

    public function show_user($id): View
    {
        // Récupérer le personnel par son ID
        $personnel = Personnel::with('user')->findOrFail($id);
        // Récupérer l'utilisateur associé au personnel
        $user = User::where('personnel_id', $personnel->id)->with('roles')->first();
        // Ajouter un attribut `type` à l'objet `$user`
        if ($user) {
            $user->type = 'personnel'; // Ajouter l'attribut `type`
        }
        $roles = Role::all();
        // Récupérer les rôles associés à l'utilisateur
        $userRoles = $user ? $user->roles->pluck('id')->toArray() : [];

        // Ajouter un attribut `existe` à chaque rôle
        foreach ($roles as $role) {
            $role->existe = false;
            foreach ($userRoles as $userRoleId) {
                if ($role->id == $userRoleId) {
                    $role->existe = true;
                    break; // Sortir de la boucle une fois que nous avons trouvé une correspondance
                }
            }
        }

        return view('dashboard.user.personnel.user_compte_detail', compact('personnel', 'user', 'roles'));
    }

    /**
     * Handle an incoming registration request.
     *
     * **/
    public function storeUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'type' => 'required|string|max:100',
            'user' => 'required|integer'
        ], [
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Veuillez fournir une adresse email valide.',
            'email.max' => 'L\'adresse email ne peut pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'type.required' => 'Le type est obligatoire.',
            'type.string' => 'Le type doit être une chaîne de caractères.',
            'type.max' => 'Le type ne peut pas dépasser 100 caractères.',
            'user.required' => 'L\'identifiant utilisateur est obligatoire.',
            'user.integer' => 'L\'identifiant utilisateur doit être un entier.',
            'user.exists' => 'L\'utilisateur sélectionné n\'existe pas.'
        ]);


        $etudiantId = null;
        $personnelId = null;

        if ($request->type === 'personnel') {
            $data = Personnel::findOrFail($request->user);
            $personnelId = $data->id;
        } elseif ($request->type === 'etudiant') {
            $data = Etudiant::findOrFail($request->user);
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
            'is_active'=>true
        ];

        $user = User::create($user_data);
        $this->toggleRole($user, $request->type, $data->peut_donner_cours);
        $account = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ];

        Mail::to($user->email)->send(new Contact($account));

        notify()->success('Compte créé avec succès pour ' . $data->nom . ' ' . $data->prenom, 'Succès');

        return redirect()->back();
    }

    private function toggleRole(User $user, string $type, ?bool $peut_donner_cours = false  )
    {
        if ($type == 'personnel' ) {
            if($peut_donner_cours == true)
            {
                $user->assignRole('Enseignant');
            }
            // Assigner le rôle "Personnel" si la variable peut_donner_cours est vraie

        } elseif ($type == 'etudiant') {
            // Assigner le rôle "Etudiant"
            $user->assignRole('Etudiant');
        }
    }


    public function updateUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'type' => 'required|string|max:100',
            'user' => 'required|integer|'
        ], [
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Veuillez fournir une adresse email valide.',
            'email.max' => 'L\'adresse email ne peut pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'type.required' => 'Le type est obligatoire.',
            'type.string' => 'Le type doit être une chaîne de caractères.',
            'type.max' => 'Le type ne peut pas dépasser 100 caractères.',
            'user.required' => 'L\'identifiant utilisateur est obligatoire.',
            'user.integer' => 'L\'identifiant utilisateur doit être un entier.',
            'user.exists' => 'L\'utilisateur sélectionné n\'existe pas.'
        ]);


        if ($request->type == 'personnel') {
            $data = Personnel::find($request->user);;
        } elseif ($request->type == 'etudiant') {
            $data = Etudiant::findOrFail($request->user);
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

    public function status(Request $request)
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

    private function generateComplexPassword()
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

    public function etudiant_create(): View
    {
        $etudiants = Etudiant::doesntHave('user')->where('isdelete', false)->get();
        return view('dashboard.user.etudiant.addAccount', compact('etudiants'));
    }

    public function show_user_etudiant($id): View
    {
        // Récupérer l'étudiant par son ID
        $etudiant = Etudiant::with('user')->findOrFail($id);

        // Récupérer l'utilisateur associé à l'étudiant
        $user = User::with('roles')->where('etudiant_id', $etudiant->id)->first();
        // Ajouter un attribut `type` à l'objet `$user`
        if ($user) {
            $user->type = 'etudiant'; // Ajouter l'attribut `type`
        }
        // Récupérer tous les rôles
        $roles = Role::all();
        // Récupérer les rôles associés à l'utilisateur
        $userRoles = $user ? $user->roles->pluck('id')->toArray() : [];

        // Ajouter un attribut `existe` à chaque rôle
        foreach ($roles as $role) {
            $role->existe = false;
            foreach ($userRoles as $userRoleId) {
                if ($role->id == $userRoleId) {
                    $role->existe = true;
                    break; // Sortir de la boucle une fois que nous avons trouvé une correspondance
                }
            }
        }
        // Déboguer les rôles pour vérifier l'ajout de l'attribut `existe`

        return view('dashboard.user.etudiant.user_compte_detail', compact('etudiant', 'user', 'roles'));
    }

    /**
     * Get the roles associated with a user.
     *
     * @param int $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRoles(Request $request, $userId)
    {
        // Vous pouvez adapter la logique en fonction de la manière dont le type d'utilisateur affecte les rôles
        if ($request->type === 'etudiant') {
            $user = User::with('roles')->findOrFail($userId);
        } elseif ($request->type === 'personnel') {
            $user = User::with('roles')->findOrFail($userId);
        }

        return response()->json($user->roles);
    }

    public function listUserPersonnel()
    {
        $personnels = Personnel::whereHas('user')->where('isdelete', false)->with('user.roles')->get();
        $search = '';
        return view('dashboard.user.personnel.list_user', compact('personnels', 'search'));
    }

    public function listUserEtudiant()
    {
        $etudiants = Etudiant::whereHas('user')->where('isdelete', false)->get();
        $search = '';
        return view('dashboard.user.etudiant.list_user', compact('etudiants', 'search'));
    }

    public function searchlist(Request $request)
    {

        if ($request->type === 'personnel') {
            $personnels = Personnel::whereHas('user', function ($query) use ($request) {
                $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $request->search . '%')
                    ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $request->search . '%');
            })->where('isdelete', false)->get();
            $search = $request->search;
            return view('dashboard.user.personnel.list_user', compact('personnels', 'search'));
        } elseif ($request->type === 'etudiant') {
            $etudiants = Etudiant::whereHas('user', function ($query) use ($request) {
                $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $request->search . '%')
                    ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $request->search . '%');
            })->where('isdelete', false)->get();
            $search = $request->search;
            return view('dashboard.user.etudiant.list_user', compact('etudiants', 'search'));
        }
    }

    public function listUserEtudiantPdf(Request $request)
    {
        $q = $request->input('q', '');

        $etudiants = Etudiant::whereHas('user', function ($query) use ($q) {
            if (!empty($q)) {
                $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $q . '%')
                    ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $q . '%');
            }
        })->where('isdelete', false)->get();

        $pdf = PDF::loadView('pdf.listUserEtudiant', compact('etudiants'))
            ->setPaper('A4');

        return $pdf->download('listUserEtudiant.pdf');
    }


    public function listUserPersonnelPdf(Request $request)
    {
        $q = $request->input('q', '');

        $personnels = Personnel::whereHas('user', function ($query) use ($q) {
            if (!empty($q)) {
                $query->where(DB::raw("CONCAT(nom, ' ', prenom)"), 'LIKE', '%' . $q . '%')
                    ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'LIKE', '%' . $q . '%');
            }
        })->where('isdelete', false)->get();

        $pdf = PDF::loadView('pdf.listUserPersonnel', compact('personnels'))
            ->setPaper('A4');

        return $pdf->download('listUserPersonnel.pdf');
    }
}
