<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonneePersonnelController extends Controller
{
    /**
     * Afficher le profil d’un utilisateur
     */
    public function indexProfile(Profile $profile)
    {
        return view('admin.donnee_personnel.show', compact('profile'));
    }

    /**
     * Mettre à jour le profil
     */
    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'telephone'        => 'nullable|string|max:20',
            'adresse'          => 'nullable|string|max:255',
            'ville'            => 'nullable|string|max:255',
            'genre'            => 'nullable|string|max:50',
            'photo'            => 'nullable|image|max:800',
        ]);

        // 📸 Gestion photo
        if ($request->hasFile('photo')) {
            if ($profile->photo) {
                Storage::delete($profile->photo);
            }

            $profile->photo = $request->file('photo')->store('profiles', 'public');
        }

        // 💾 Mise à jour
        $profile->update($request->except('photo'));

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
