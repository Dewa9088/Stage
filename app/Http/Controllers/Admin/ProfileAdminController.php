<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\ProfileFormRequest;

class ProfileAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

      /**
     * Display the user's profile.
     */
    public function index()
    {
        $number = Profile::where('user_id', '=', Auth::user()->id)->count();
        if ($number < 1) {
            Profile::create([
                'user_id' => Auth::user()->id
            ]);
        }

        // Vérifie si le profil de l'utilisateur existe, sinon le crée
        $profile = Profile::firstOrNew(['user_id' => Auth::id()]);

        return view('admin.profiles.index', [
            'profile' => $profile
        ]);
    }

    private function extractData(ProfileFormRequest $request, Profile $profile): array
    {
        $data = $request->validated();
        /** @var UploadedFile $image */
        $image = $request->validated('photo');
        if ($image === null || $image->getError()) {
            return $data;
        }
        if ($profile->photo) {
            Storage::disk('public')->delete($profile->photo);
        }
        $data['photo'] = $image->store('profiles', 'public');
        return $data;
    }

    /**
     * Met à jour le profil de l'utilisateur.
     */
    public function update(ProfileFormRequest $request, Profile $profile)
    {

        //dd($im);
        $profile->update($this->extractData($request, $profile));
        return redirect()->route('admin.profile.index')->with('success', 'Profil mis à jour avec succès.');
    }

        /**
     * Désactive le compte de l'utilisateur.
     */
    public function deactivate(Request $request)
    {
        $user = Auth::user();

        // Vous pouvez ajouter une logique pour sauvegarder des données importantes avant de supprimer l'utilisateur

        Auth::logout();

        // Supprime le compte de l'utilisateur
        //$user->delete();

        return redirect('/')->with('success', 'Votre compte a été supprimé avec succès.');
    }
}

