<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $Users = User::paginate();

        return view('users.index', compact('Users'));
    }

    public function show(User $user)
    {
        $User = $user;

        return view('users.show', compact('User'));
    }

    public function edit(User $user)
    {
        $User = $user;
        $roles = Role::orderBy('label')->get();

        return view('users.edit', compact('User', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'roles' => 'sometimes|array',
            'roles.*' => 'integer|exists:roles,id',
        ]);

        $user->name = $data['name'];
        $user->save();

        $roles = Role::whereIn(
            'id',
            $data['roles'] ?? []
        )->get();

        $user->syncRoles($roles);

        return redirect()
            ->route('users.edit', $user->id)
            ->with('info', 'Usuario actualizado correctamente');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('info', 'Usuario eliminado correctamente');
    }
}

