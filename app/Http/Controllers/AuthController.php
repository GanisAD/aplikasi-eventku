<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('dashboard')
                : redirect()->route('panitia.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nrp' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'nrp.required' => 'Masukkan NRP atau username Anda.',
            'password.required' => 'Masukkan password Anda.',
        ]);

        $credentials = [
            'nrp' => trim($validated['nrp']),
            'password' => $validated['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('nrp'))
                ->withErrors(['nrp' => 'NRP atau password tidak sesuai.']);
        }

        $request->session()->regenerate();

        $defaultRoute = Auth::user()->isAdmin()
            ? route('dashboard')
            : route('panitia.dashboard');

        return redirect()->intended($defaultRoute);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
