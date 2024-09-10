<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\dashboard\Controller;
use App\Models\Etudiant;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        if ($user->personnel_id !== null) {
            // Si l'utilisateur est un personnel
            $user->type = "Personnel";
            $infoUser = Personnel::where('id', $user->personnel_id)->with('user')->first();
        } elseif ($user->etudiant_id !== null) {
            // Si l'utilisateur est un étudiant
            $user->type = "Etudiant";
            $infoUser = Etudiant::where('id', $user->etudiant_id)->with('user')->first();
        }
        return view('profile.profil_user.update_password', compact('infoUser', 'user'));
    }
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        // Valider les données
        $request->validate([
            'update_password_current_password' => ['required'],
            'update_password_password' => [
                'required',
                'confirmed',
                Password::defaults(),
                // Ajoutez la règle regex pour les critères personnalisés
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', // Exemple de regex : au moins 8 caractères, une lettre et un chiffre
            ],
        ], [
            'update_password_current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'update_password_password.required' => 'Le nouveau mot de passe est obligatoire.',
            'update_password_password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'update_password_password.regex' => 'Le mot de passe de 8 caractères minimum avec au moins une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial.',
            'update_password_password.password' => 'Le mot de passe ne répond pas aux critères de sécurité.',
        ]);

        $user = Auth::user();

        // Vérifier que l'ancien mot de passe est correct
        if (!Hash::check($request->update_password_current_password, $user->password)) {
            return back()->withErrors(['update_password_current_password' => 'Mot de passe actuel incorrect.']);
        } elseif (Hash::check($request->update_password_password, $user->password)) {
            // Vérifie si le nouveau mot de passe est identique à l'ancien mot de passe
            return back()->withErrors(['update_password_password' => 'Le nouveau mot de passe ne peut pas être identique à l\'ancien.']);
        } else {
            $password = Hash::make($request->update_password_password);
            $user = User::find($user->id);
            $user->update(['password' => $password]);
        }
        // Mettre à jour le mot de passe de l'utilisateur
        if ($user) {
            notify()->success('Mot de passe mis à jour avec succès.', 'Mot De Passe');

            return redirect()->route('profile.index');
        } else {
            notify()->error('Echec de la mise à jour du mot de passe.', 'Erreur');

            return back();
        }
    }
}
