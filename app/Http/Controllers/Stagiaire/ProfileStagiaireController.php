<?php

namespace App\Http\Controllers\Stagiaire;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Stagiaire\ProfileStagiaireFormRequest;

class ProfileStagiaireController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('auth');
        //$this->authorizeResource(Profile::class, 'Profile'); // Utilise la méthode authorize fournie par le trait
    }

    /**
     * Display a listing of the resource.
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
        return view('stagiaire.profiles.index', [
            'profile' => $profile
        ]);

    }

    private function extractData(ProfileStagiaireFormRequest $request, Profile $profile): array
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
    public function update(ProfileStagiaireFormRequest $request, Profile $profile)
    {
        dd($profile->update($this->extractData($request, $profile)));
        return redirect()->route('admin.profile.index')->with('success', 'Profil mis à jour avec succès.');
    }
}
