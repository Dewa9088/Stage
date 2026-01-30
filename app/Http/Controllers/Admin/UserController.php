<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::with('roles')->paginate(10);
        $roles = Role::all();

        $nombreUtilisateurs = User::count();
        $usersConnect = User::whereNotNull('email_verified_at')->count();
        $usersNotConnect = User::whereNull('email_verified_at')->count();
        $usersAdmin = User::role('admin')->count();

        return view('admin.users.index', compact(
            'users',
            'roles',
            'nombreUtilisateurs',
            'usersConnect',
            'usersNotConnect',
            'usersAdmin'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'roles'    => 'required|array'
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Spatie
        $user->syncRoles($validated['roles']);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Utilisateur créé avec succès');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'roles' => 'required|array',
        ]);

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password'])
            ]);
        }

        $user->syncRoles($validated['roles']);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Utilisateur mis à jour');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas vous supprimer');
        }

        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Utilisateur supprimé');
    }
}
