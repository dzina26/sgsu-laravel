<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Afficher la page de connexion
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Gérer la connexion utilisateur
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Redirection selon le rôle
        if (Auth::user()->role === 'encadreur') {
            return redirect()->route('encadreur.dashboard');
        }

        if (Auth::user()->role === 'etudiant') {
            return redirect()->route('etudiant.dashboard');
        }

        if (Auth::user()->role === 'responsable') {
            return redirect()->route('responsable.dashboard');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Déconnexion
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}