<?php

namespace App\Http\Controllers\Auth;

use Exception;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\RegisterFormRequest;

class RegisterController extends Controller
{
    /**
     * Affiche le formulaire d'inscription
     */
    public function index()
    {
        return view('auth.register');
    }

    /**
     * Création du compte + profil + redirection par rôle
     */
   public function register(RegisterFormRequest $request)
{
    DB::beginTransaction();

    try {
        // Création utilisateur
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Rôle par défaut
        $user->assignRole('user');

        // Profil
        Profile::create([
            'user_id' => $user->id,
        ]);

        // Connexion automatique
        Auth::login($user);

        DB::commit();

        // REDIRECTION SELON LE RÔLE
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.home.index');
        }

        if ($user->hasRole('encadreur')) {
            return redirect()->route('responsable.home-responsable.index');
        }
         // USER
        if ($user->hasRole('user')) {
            return redirect()->route('internaute.profile.index');
        }


        // USER NORMAL
        return redirect()->route('internaute.home-user.index');

    } catch (Exception $e) {
        DB::rollBack();

        return back()->withErrors([
            'message' => 'Erreur lors de la création du compte.'
        ]);
    }
}

}
