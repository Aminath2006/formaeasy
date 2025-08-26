<?php

namespace App\Http\Controllers\Auth;

use App\Models\Customize;
use Illuminate\View\View;
use App\Models\Description;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Providers\RouteServiceProvider;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Controllers\dashboard\Controller;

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
            $description = null;
        }

        $app_name = Customize::all()->last();
        if ($app_name && $app_name->appName) {
            $appName = $app_name->appName;
        } else {
            $appName = 'App';
        }

        return view('auth.login', compact('description', 'appName'));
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
        if (Auth::user()->etudiant_id != null || Auth::user()->etudiant_id != 0) {
            return redirect()->route('profile.index');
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
