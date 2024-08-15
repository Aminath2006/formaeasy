<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Personnel;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Etudiant;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function index()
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

        return view('profile.profil_user.profil', compact('infoUser', 'user'));
    }


    public function edit_view()
    {
        $user = Auth::user();

        if ($user->personnel_id !== null) {
            // Si l'utilisateur est un personnel
            $infoUser = Personnel::where('id', $user->personnel_id)->first();
            $user->type = "Personnel";
        } elseif ($user->etudiant_id !== null) {
            // Si l'utilisateur est un étudiant
            $infoUser = Etudiant::where('id', $user->etudiant_id)->first();
            $user->type = "Etudiant";
        }

        return view('profile.profil_user.profil_update', compact('infoUser', 'user'));
    }


    public function update_view_profile(Request $request)
    {
        $validatedData = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        if ($user->personnel_id !== null) {
            // Si l'utilisateur est un personnel
            $infoUser = Personnel::where('id', $user->personnel_id)->first();
            $storagePath = 'public/enseignants/';
        } elseif ($user->etudiant_id !== null) {
            // Si l'utilisateur est un étudiant
            $infoUser = Etudiant::where('id', $user->etudiant_id)->first();
            $storagePath = 'public/etudiants/';
        }

        if ($request->hasFile('photo')) {
            // Suppression de l'ancienne image si elle existe
            if ($infoUser->photo && Storage::exists($storagePath . $infoUser->photo)) {
                Storage::delete($storagePath . $infoUser->photo);
            }

            $imagePath = $request->file('photo');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs($storagePath, $name);
            $validatedData['photo'] = $name;

            // Mise à jour de la photo
            $infoUser->update([
                'photo' => $name
            ]);
        }

        if ($infoUser) {
            notify()->success('Photo mise à jour avec succès', 'Succès');
            return redirect()->route('profile.index');
        } else {
            notify()->error('Erreur lors de la mise à jour de la photo.', 'Erreur');
            return redirect()->back();
        }
    }



    public function information()
    {
        $user = Auth::user();

        if ($user->personnel_id !== null) {
            // Si l'utilisateur est un personnel
            $infoUser = Personnel::where('id', $user->personnel_id)->first();
            $user->type = "Personnel";
        } elseif ($user->etudiant_id !== null) {
            // Si l'utilisateur est un étudiant
            $infoUser = Etudiant::where('id', $user->etudiant_id)->first();
            $user->type = "Etudiant";
        }

        return view('profile.profil_user.update_information', compact('infoUser', 'user'));
    }


    public function updateInformation(Request $request)
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255']
        ]);

        $user = Auth::user();

        if ($user->personnel_id !== null) {
            // Si l'utilisateur est un personnel
            $infoUser = Personnel::where('id', $user->personnel_id);
        } elseif ($user->etudiant_id !== null) {
            // Si l'utilisateur est un étudiant
            $infoUser = Etudiant::where('id', $user->etudiant_id);
        }

        $user_name_update = User::find($user->id);
        $user_name_update->update([
            'name' => $request->nom . ' ' . $request->prenom
        ]);

        $infoUser->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom
        ]);

        if ($user_name_update && $infoUser) {
            notify()->success('Informations personnelles mises à jour avec succès', 'Succès');
            return redirect()->route('profile.index');
        } else {
            notify()->error('Erreur lors de la mise à jour des informations personnelles', 'Erreur');
            return redirect()->back();
        }
    }


    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();
        notify()->success('profile-updated', 'Succès');

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
