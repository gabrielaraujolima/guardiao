<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'cpf' => ['required'],
            'password' => ['required']
        ]);

        $has = fn(Builder $query) => $query->whereHas('details', function ($q) use ($credentials) {
            $q->where('cpf', preg_replace('/[^0-9]/', '', $credentials['cpf']));
        });

        if (Auth::attempt(array_merge(['password' => $credentials['password']], [$has]))) {
            $request->session()->regenerate();
            return redirect()->intended(route('app.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.'
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
