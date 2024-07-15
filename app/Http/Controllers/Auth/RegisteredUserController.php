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

        return redirect()->back()->with('success', 'Compte Creer Avec Succes pour l\'employé' . $personnel->nom . ' ' . $personnel->prenom);
    }
    public function update (Request $request, Personnel $personnel) {
            $request->validate([
                'email' => 'required|email|max:255|unique:users,email',
            ]);
            dd($personnel);
        $user = $personnel->user;
        $password = $this->generateComplexPassword();
        $user_new_data = [
            'email' => $request->input('email'),
            'password' => Hash::make($password),
        ];
        dd($user);
        if ($user) {
            $user->update($user_new_data);

            // Send email notification if needed
            $account = [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $password,
            ];

            Mail::to($user->email)
                ->send(new Contact($account));

            return redirect()->back()->with('success', 'Informations du personnel mises à jour avec succès.');
        }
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
}
