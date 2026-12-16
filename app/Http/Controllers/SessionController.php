<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:64'],
            'password' => ['required', 'string'],
        ]);

        $username = strtolower($validated['username']);
        $ipKey = 'login-ip:'.$request->ip();
        $userKey = 'login:'.$username.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($ipKey, 30) || RateLimiter::tooManyAttempts($userKey, 5)) {
            abort(429);
        }

        if (! Auth::attempt(['username' => $username, 'password' => $validated['password']])) {
            RateLimiter::hit($ipKey, 60);
            RateLimiter::hit($userKey, 60);

            throw ValidationException::withMessages([
                'username' => 'Hibás felhasználónév vagy jelszó.',
            ]);
        }

        RateLimiter::clear($userKey);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
