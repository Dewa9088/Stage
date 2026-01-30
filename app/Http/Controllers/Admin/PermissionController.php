<?php

namespace App\Http\Controllers\Admin;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PermissionFormRequest;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.permissions.index', [
            'permissions' => Permission::orderBy('id', 'desc')->paginate(8)
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionFormRequest $request)
    {
        Permission::create($request->validated());
        return to_route('admin.permission.index')->with('success', 'Permission ajouté avec succès !');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(PermissionFormRequest $request, Permission $permission)
    {
        $permission->update($request->validated());
        return to_route('admin.permission.index')->with('success', 'Permission modifié avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Permission $permission)
    {
        $permission->delete();
        return to_route('admin.permission.index')->with('success', 'Permission supprimé avec succès !');
    }
}
