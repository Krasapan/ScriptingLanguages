<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name')->toArray();
        $selected = $user->roles->pluck('name')->toArray();
        return view('users.edit', compact('user', 'roles', 'selected'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $roles = $request->input('roles', []);

        // ЗАХИСТ: не можна зняти роль admin із самого себе
        if ($user->id === auth()->id() && $user->hasRole('admin') && !in_array('admin', $roles)) {
            return back()->withInput()->withErrors(['roles' => 'Ви не можете зняти роль "admin" із самого себе!']);
        }

        $user->syncRoles($roles);

        return redirect()->route('users.index')->with('success', 'Ролі успішно оновлено.');
    }
}
