<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Contact;
use App\Models\Personnel;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('dashboard.personnel.test');
    }

    public function sendPersonnelData(Request $request)
    {
        $personnels = Personnel::withoutUser()->get();
        return response()->json(['personnels' => $personnels]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'unique:users|email|max:255',
        ]);

        $personnel = Personnel::findOrFail($request->personnel);
        $password = $this->generateComplexPassword(10);
        $user_data = [
            'name' => $personnel->nom . ' ' . $personnel->prenom,
            'email' => $request->input('email'),
            'personnel_id' => $personnel->id,
            'password' => Hash::make($password),
        ];
        
        $user = User::create($user_data);

        $account = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ];

        Mail::to($user->email)
            ->send(new Contact($account));

        return redirect()->route('personnels.index')->with('success', 'Compte Creer Avec Succes pour l\'employé' . $personnel->nom . ' ' . $personnel->prenom);

    }

    private function generateComplexPassword($length)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $specialCharacters = '!@#$%^&*()-_=+<>?';

        $allCharacters = $characters . $numbers . $specialCharacters;

        $password = '';
        $password .= $characters[random_int(0, strlen($characters) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $specialCharacters[random_int(0, strlen($specialCharacters) - 1)];

        for ($i = 3; $i < $length; $i++) {
            $password .= $allCharacters[random_int(0, strlen($allCharacters) - 1)];
        }

        return str_shuffle($password);
    }
}
