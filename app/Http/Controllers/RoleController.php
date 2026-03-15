<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display the form to edit a role's permissions.
     */
    public function edit(Role $role): View
    {
        // Only get permissions that match the role's guard
        $permissions = Permission::where('guard_name', $role->guard_name)
            ->orderBy('name')
            ->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update a role's permissions.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        // Get valid permission IDs that match the role's guard
        $permissionIds = $request->input('permissions', []);
        
        // Filter to ensure permissions exist and match the guard
        $validPermissions = Permission::where('guard_name', $role->guard_name)
            ->whereIn('id', $permissionIds)
            ->pluck('id')
            ->toArray();

        $role->syncPermissions($validPermissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role permissions updated successfully.');
    }

    /**
     * Display the form to assign users to roles.
     */
    public function assignUsers(): View
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();
        
        return view('roles.assign-users', compact('users', 'roles'));
    }

    /**
     * Update a user's roles.
     */
    public function updateUserRoles(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'integer|exists:roles,id',
        ]);

        // Get valid role IDs
        $roleIds = $request->input('roles', []);
        
        // Filter to ensure roles exist
        $validRoles = Role::whereIn('id', $roleIds)
            ->pluck('id')
            ->toArray();

        $user->syncRoles($validRoles);

        return redirect()
            ->route('roles.assign-users')
            ->with('success', 'User roles updated successfully.');
    }
}
