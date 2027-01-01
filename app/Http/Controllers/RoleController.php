<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $Roles = Role::paginate();

        return view('roles.index', compact('Roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('label')->get();

        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'required|string|max:120|unique:roles,slug|unique:roles,name',
            'description' => 'nullable|string',
            'special' => 'nullable|in:all-access,no-access',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role = new Role();
        $role->name = $data['slug'];
        $role->slug = $data['slug'];
        $role->label = $data['name'];
        $role->description = $data['description'] ?? null;
        $role->special = $data['special'] ?? null;
        $role->guard_name = 'web';
        $role->save();

        $permissions = Permission::whereIn(
            'id',
            $data['permissions'] ?? []
        )->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.edit', $role->id)
            ->with('info', 'Rol creado correctamente');
    }

    public function show(Role $role)
    {
        $Role = $role;

        return view('roles.show', compact('Role'));
    }

    public function edit(Role $role)
    {
        $Role = $role;
        $permissions = Permission::orderBy('label')->get();

        return view('roles.edit', compact('Role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('roles', 'slug')->ignore($role->id),
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'description' => 'nullable|string',
            'special' => 'nullable|in:all-access,no-access',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role->name = $data['slug'];
        $role->slug = $data['slug'];
        $role->label = $data['name'];
        $role->description = $data['description'] ?? null;
        $role->special = $data['special'] ?? null;
        $role->guard_name = 'web';
        $role->save();

        $permissions = Permission::whereIn(
            'id',
            $data['permissions'] ?? []
        )->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.edit', $role->id)
            ->with('info', 'Rol actualizado correctamente');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('info', 'Rol eliminado correctamente');
    }
}

