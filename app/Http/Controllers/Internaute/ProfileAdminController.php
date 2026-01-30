<?php

namespace App\Http\Controllers\Internaute;

use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileFormRequest;

class ProfileAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* =========================
     * PROFIL UTILISATEUR
     * ========================= */

    private function getProfile(): Profile
    {
        return Profile::firstOrCreate([
            'user_id' => Auth::id()
        ]);
    }

    public function indexProfile()
    {
        return view('internaute.profiles', [
            'profile' => $this->getProfile()
        ]);
    }

    public function index()
    {
        return view('internaute.index', [
            'profile' => $this->getProfile()
        ]);
    }

    public function famille()
    {
        return view('internaute.famille', [
            'profile' => $this->getProfile()
        ]);
    }

    public function contacts()
    {
        return view('internaute.contact', [
            'profile' => $this->getProfile()
        ]);
    }

    public function documents()
    {
        return view('internaute.documents');
    }

    /* =========================
     * UPDATE IDENTITÉ
     * ========================= */

    public function updateIdentite(ProfileFormRequest $request)
    {
        $profile = $this->getProfile();
        $data = $request->validated();

        // ===== UPLOAD PHOTO =====
        if ($request->hasFile('photo')) {
            if ($profile->photo) {
                Storage::disk('public')->delete($profile->photo);
            }

            $data['photo'] = $request->file('photo')
                ->store('profiles/photos', 'public');
        }

        $profile->update($data);

        $profile->update([
            'identite_complete' => true
        ]);

        return back()->with('success', 'Identité enregistrée avec succès.');
    }

    /* =========================
     * UPDATE FAMILLE
     * ========================= */

    public function updateFamille(ProfileFormRequest $request)
    {
        $profile = $this->getProfile();

        $profile->update($request->validated());

        $profile->update([
            'famille_complete' => true
        ]);

        return back()->with('success', 'Informations familiales enregistrées.');
    }

    /* =========================
     * UPDATE CONTACTS
     * ========================= */

    public function updateContacts(ProfileFormRequest $request)
    {
        $profile = $this->getProfile();

        $profile->update($request->validated());

        $profile->update([
            'contact_complete' => true
        ]);

        return back()->with('success', 'Contacts enregistrés.');
    }
}
