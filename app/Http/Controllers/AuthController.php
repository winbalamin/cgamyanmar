<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = config('cga.admin');

        if (
            strcasecmp($data['email'], (string) $admin['email']) !== 0
            || ! hash_equals((string) $admin['password'], $data['password'])
        ) {
            return back()
                ->withErrors(['email' => __('These credentials do not match our records.')])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        $request->session()->put('cga_admin', $data['email']);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('cga_admin');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
