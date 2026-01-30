<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleFormRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Liste des rôles
     */
    public function index()
    {
        return view('admin.roles.index', [
            'roles' => Role::with('permissions')->latest()->get(),
            'permissions' => Permission::pluck('name', 'id'),
            'role' => new Role(),
        ]);
    }

    /**
     * Création d'un rôle
     */
    public function store(RoleFormRequest $request)
    {
        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web', // 🔐 bonne pratique
        ]);

        // 🔥 Conversion des IDs en noms de permissions
        if ($request->filled('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)
                ->pluck('name')
                ->toArray();

            $role->syncPermissions($permissions);
        }

        return redirect()
            ->route('admin.role.index')
            ->with('success', 'Rôle ajouté avec succès');
    }

    /**
     * Mise à jour d'un rôle
     */
    public function update(RoleFormRequest $request, Role $role)
    {
        $role->update([
            'name' => $request->name,
        ]);

        // 🔥 Conversion des IDs en noms de permissions
        if ($request->filled('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)
                ->pluck('name')
                ->toArray();

            $role->syncPermissions($permissions);
        } else {
            // Si aucune permission n'est envoyée → on retire tout
            $role->syncPermissions([]);
        }

        return redirect()
            ->route('admin.role.index')
            ->with('success', 'Rôle modifié avec succès');
    }

    /**
     * Suppression d'un rôle
     */
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()
            ->route('admin.role.index')
            ->with('success', 'Rôle supprimé avec succès');
    }
}
