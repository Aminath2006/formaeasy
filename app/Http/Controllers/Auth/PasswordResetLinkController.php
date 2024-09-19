<?php

namespace App\Http\Controllers\Auth;

use App\Models\Customize;
use Illuminate\View\View;
use App\Models\Description;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\dashboard\Controller;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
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
        $app_name = Customize::all()->last();
        if ($app_name->appName) {
            $appName = $app_name->appName;
        } else {
            $appName = 'App';
        }
        return view('auth.forgot-password', compact('appName', 'description'));
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput($request->only('email'))
                ->withErrors(['email' => __($status)]);
    }
}
