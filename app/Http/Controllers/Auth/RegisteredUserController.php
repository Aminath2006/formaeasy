<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Contact;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $personnels = Personnel::with('user')->get();
        // dd($personnels);
        return view('dashboard.personnel.addAccount', compact('personnels'));
    }

    public function sendPersonnelData(Request $request)
    {
        $personnels = Personnel::withoutUser()->get();
        return response()->json(['personnels' => $personnels]);
    }


    public function search(Request $request)
    {
        if ($request->ajax()) {
            $personnels = Personnel::where('nom', 'LIKE', '%' . $request->search . '%')
                ->orWhere('prenom', 'LIKE', '%' . $request->search . '%')
                ->get();
            $html = view('dashboard.personnel.search', compact('personnels'))->render();
            return response()->json(['html' => $html]);
        }
    }
    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'unique:users|email|max:255',
        ]);

        $personnel = Personnel::findOrFail($request->personnel);
        $password = $this->generateComplexPassword();
        $user_data = [
            'name' => $personnel->nom . ' ' . $personnel->prenom,
            'email' => $request->input('email'),
            'personnel_id' => $personnel->id,
            'password' => Hash::make($password),
        ];
        // dd($user_data);
        $user = User::create($user_data);

        $account = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ];

        Mail::to($user->email)
            ->send(new Contact($account));

        return redirect()->back()->with('success', 'Compte Creer Avec Succes pour l\'employé ' . $personnel->nom . ' ' . $personnel->prenom);
    }
    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
        ]);

        $personnel = Personnel::find($request->input('personnel'));

        $user = $personnel->user;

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

        return redirect()->back()->with('success', 'Informations du personnel mises à jour avec succès.');
    }

    public function addform(Request $request)
    {
        $personnel = Personnel::findOrFail($request->id);
        $html = view('dashboard.personnel.formaddAccount', compact('personnel'))->render();
        return response()->json(['html' => $html]);
    }

    public function editform(Request $request)
    {
        $personnel = Personnel::findOrFail($request->id);
        $html = view('dashboard.personnel.formeditAccount', compact('personnel'))->render();
        return response()->json(['html' => $html]);
    }


    public function status(Request $request)
    {
        $request->validate([
            'personnel_id' => 'required|exists:personnels,id'
        ]);

        $personnel = Personnel::findOrFail($request->personnel_id);
        $user = $personnel->user;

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

    public function etudiantstore () {
        
    }
}
