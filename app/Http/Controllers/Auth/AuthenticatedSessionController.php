<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\dashboard\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Description;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $description = [];
        $descriptions = Description::all();
        foreach ($descriptions as $item) {
            $description[$item->id] = $item->description;
        }
        if ($description == []) {
            $description = null ;
        }
        return view('auth.login', compact('description'));
    }

    public function statusCompte()
    {
        return view('auth.compte.status');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        if (Auth::user()->etudiant_id  != null || Auth::user()->etudiant_id != 0)
        {
            return redirect()->route('profile.index');
        } else if ((Auth::user()->personnel_id != null || Auth::user()->personnel_id != 0) && Auth::user()->roles()->where('role_id', 4)->exists()) {
            return redirect()->route('dashboard.indexEnseignant');
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
