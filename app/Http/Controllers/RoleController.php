<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Spatie\Permission\Models\Role;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;

class RoleController extends Controller
{
    //
    public function index(){
        $roles=Role::whereNotIn('name', ['Admin', 'Super Admin'])->get();
        return view('dashboard.roles.index', compact('roles'));
    }

    public function add(){
        return view('dashboard.roles.add.index');
    }

    public function store(StoreRoleRequest $request){
        $validated = $request->validated();
        $role = Role::create([
            'name' => $validated['name'],
        ]);
        $role->givePermissionTo($validated['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');

    }

    public function edit(Role $role){
        if($role->name === User::ROLE_ADMIN || $role->name === User::ROLE_SCHOOL_ADMIN){
            return redirect()->route('roles.index')->with('error', 'Cannot modify this role.');
        }
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('dashboard.roles.edit.index', compact('role', 'rolePermissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role){
        $validated = $request->validated();
        $role->update([
            'name' => $validated['name'],
        ]);
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->back()->with('success', 'Role updated successfully.');

    }

    public function delete(Request $request)
    {
        $validated = $request->validate([
            'old_role' => 'required|exists:roles,id',
            'new_role' => 'required|exists:roles,id|different:old_role',
        ]);

        $oldRole = Role::findOrFail($validated['old_role']);
        $newRole = Role::findOrFail($validated['new_role']);

        // Block system roles
        if (in_array($oldRole->name, [User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete this protected role.');
        }

        // STEP 1: Get all users with old role
        $users = $oldRole->users;

        foreach ($users as $user) {

            // STEP 2: Replace old role with new role
            $user->syncRoles([$newRole->name]);

            // STEP 3: Assign permissions of new role to user
            // (only extra permissions if you're using your latest setup)
            $rolePermissions = $newRole->permissions->pluck('name')->toArray();

            // Give only missing permissions
            $user->syncPermissions($rolePermissions);
        }

        // STEP 4: Delete the old role
        $oldRole->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted and users reassigned successfully.');
    }
    public function getOtherRoles(Request $request){
        try{
            $request->validate([
                'roleId' => 'required|exists:roles,id',
            ]);
            $roles = Role::whereNotIn('name', ['Admin', 'Super Admin'])->where('id','!=', $request->roleId)->get();
            return response()->json(['status'=>'success', 'roles'=>$roles], 200);
        }
        catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching roles: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function getRolePermissions(Request $request)
    {

        try{
            $request->validate([
                'roleId' => 'required|exists:roles,id',
                'userId' => 'nullable|exists:users,id',
            ]);

            $role = Role::findById($request->roleId);

            // Role permissions
            $rolePermissions = $role->permissions->pluck('name')->toArray();

            // User direct permissions
            $userPermissions = [];
            if ($request->userId) {
                $user = User::find($request->userId);
                $userPermissions = $user->getDirectPermissions()->pluck('name')->toArray();
            }

            return response()->json([
                'status' => 'success',
                'role_permissions' => $rolePermissions,
                'user_permissions' => $userPermissions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching permissions: ' . $e->getMessage(),
            ], 500);
        }
    }
}
