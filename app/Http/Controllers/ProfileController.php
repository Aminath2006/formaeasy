<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function index()
    {
        $photo = 'images/users/avatar-user.png';

        if (isset(Auth::user()->personnel_id)) {
            $photo = asset('storage/enseignants/' . Auth::user()->personnel->photo);
            $infouser = Personnel::where('id', Auth::user()->personnel_id)->with('user')->first();

        } elseif (isset(Auth::user()->etudiant_id)) {
            $photo = asset('storage/etudiants/' . Auth::user()->etudiant->photo);
            $infouser = Personnel::where('id', Auth::user()->etudiant_id)->with('user')->first();

        }
        $user = Auth::user();
        return view('profile.profil_user.profil', compact('infouser', 'user', 'photo'));
    }

    public function edit_view()
    {
        $infopersonnel = Personnel::where('id', Auth::user()->personnel_id)->with('user')->first();
        return view('profile.profil_user.profil_update', compact('infopersonnel'));
    }

    public function update_view_profile(Request $request)
    {
        $validatedData = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $infopersonnel = Personnel::where('id', Auth::user()->personnel_id)->first();

        if ($request->hasFile('photo')) {
            // Suppression de l'ancienne image si elle existe
            if ($infopersonnel->photo && Storage::exists('public/enseignants/' . $infopersonnel->photo)) {
                Storage::delete('public/enseignants/' . $infopersonnel->photo);
            }

            $imagePath = $request->file('photo');
            $name = time() . '_' . $imagePath->getClientOriginalName();
            $imagePath->storeAs('public/enseignants', $name);
            $validatedData['photo'] = $name;

            // Mise à jour de la photo
            $infopersonnel->update([
                'photo' => $name
            ]);
        }

        if ($infopersonnel) {
            notify()->success('Photo mise à jour avec succès ', 'Succès');

            return redirect()->route('profile.index');
        } else {
            notify()->error('Erreur lors de la mise à jour de la photo.', 'Suppression');

            return redirect()->back();
        }
    }


    public function information()
    {
        $infopersonnel = Personnel::where('id', Auth::user()->personnel_id)->with('user')->first();
        return view('profile.profil_user.update_information', compact('infopersonnel'));
    }

    public function updateInformation(Request $request)
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255']
        ]);
        $user_name_update = User::find(Auth::user()->id);
        $user_name_update->update([
            'name' => $request->nom . ' ' . $request->prenom
        ]);

        $infopersonnel = Personnel::where('id', Auth::user()->personnel_id);
        $infopersonnel->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom
        ]);
        if ($user_name_update && $infopersonnel) {
            notify()->success('Informations personnelles mis a jour avec succès ', 'Succès');

            return redirect()->route('profile.index');
        } else {
            notify()->error('Erreur lors de la mise à jour des informations personnelles', 'Suppression');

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
