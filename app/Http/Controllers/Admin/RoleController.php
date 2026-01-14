<?php

namespace App\Http\Controllers\Admin;

use App\Events\RoleCreated;
use Illuminate\Http\Request;
use App\Http\Requests\RoleRequest;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy(function ($p) {
            return explode(' ', $p->name)[1] ?? 'general';
        });

        return view('admin.roles.create', compact('permissions'));
    }


    public function store(RoleRequest $request)
    {
        $data = $request->validated();

        $role = Role::create([
            'name' => $data['name'],
        ]);

        $permissions = $data['permissions'] ?? [];

        if (!empty($data['new_permissions'])) {
            foreach ($data['new_permissions'] as $permName) {
                if (!$permName) continue;

                $permission = Permission::firstOrCreate([
                    'name' => trim($permName),
                ]);

                $permissions[] = $permission->name;
            }
        }

        $role->syncPermissions($permissions);

        event(new RoleCreated($role, Auth::user()));

        return redirect()
            ->route('admin.roles.index')
            ->with('success', __('admin.Role created successfully'));
    }

    public function show(Role $role)
    {
        $role->load('permissions', 'users');
        return view('admin.roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        if ($role->name === 'admin') {
            abort(403);
        }

        $permissions = Permission::all()->groupBy(function ($p) {
            return explode(' ', $p->name)[1] ?? 'general';
        });

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(RoleRequest $request, Role $role)
    {
        if ($role->name === 'admin') {
            abort(403);
        }

        $data = $request->validated();

        $role->update([
            'name' => $data['name'],
        ]);

        $permissions = $data['permissions'] ?? [];

        if (!empty($data['new_permissions'])) {
            foreach ($data['new_permissions'] as $permName) {
                if (!$permName) continue;

                $permission = Permission::firstOrCreate([
                    'name' => trim($permName),
                ]);

                $permissions[] = $permission->name;
            }
        }

        $role->syncPermissions($permissions);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', __('admin.Role updated successfully'));
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'admin') {
            abort(403);
        }

        $defaultRole = Role::where('name', 'employee')->first();

        foreach ($role->users as $user) {
            $user->assignRole($defaultRole);
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', __('admin.Role deleted successfully'));
    }


    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $permission = Permission::firstOrCreate([
            'name' => trim($request->name),
            // 'guard_name' => 'admin',
        ]);

        // مهم جدًا: مسح كاش Spatie
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'permission' => $permission->name,
        ]);
    }
}
