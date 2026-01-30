<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthFormRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Affiche le formulaire de connexion
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Traite la connexion
     */
    public function login(AuthFormRequest $request)
    {
        $credentials = $request->validated();

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['error' => 'Email ou mot de passe invalide'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // ADMIN
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.home.index');
        }

        // ENCADREUR
        if ($user->hasRole('encadreur')) {
            return redirect()->route('responsable.home-responsable.index');
        }

        // USER
        if ($user->hasRole('user')) {
            return redirect()->route('internaute.profile.index');
        }
        // STAGIAIRE
        if ($user->hasRole('stagiaires')) {
            return redirect()->route('stagiaire.stag.home');
        }

        // Sécurité
        return $this->logoutAndReject();
    }


    /**
     * Déconnexion propre
     */
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Sécurité : utilisateur sans rôle valide
     */
    private function logoutAndReject()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'error' => 'Aucun rôle valide associé à ce compte.'
            ]);
    }
}
