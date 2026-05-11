<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\User;
use App\Models\School;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class StaffController extends Controller
{
    //
    public function index(School $school){
        $allPermissions = Permission::pluck('name')->toArray();
        $staff = User::where('school_id', $school->id)->with('roles')->get();
        $statuses = ['active', 'inactive'];
        $departments = ['Finance', 'Administration', 'HR', 'IT'];
        return view('dashboard.staff.index', compact('school', 'staff', 'statuses', 'departments', 'allPermissions'));
    }

    public function add(School $school){
        $roles = Role::whereNotIn('name', [User::ROLE_ADMIN , User::ROLE_SCHOOL_ADMIN])->get();
        $school->load('accounts');
        return view('dashboard.staff.add.index', compact('school', 'roles'));
    }
    public function store(StoreStaffRequest $request){
        $validated = $request->validated();
        try{
            $user = User::create([
                'school_id' => $validated['school_id'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'gender' => $validated['gender'],
                'department' => $validated['department'],
                'password' => bcrypt($validated['password']),
                'active' => User::ACTIVE,
            ]);

            $role = Role::findById($validated['role']);
            $user->assignRole($role);
            if (!empty($validated['permissions'])) {
                $user->givePermissionTo($validated['permissions']);
            }
            if (!empty($validated['account_ids'])) {
                $user->accounts()->sync($validated['account_ids']);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the staff member: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('staff.members', $validated['school_id'])->with('success', 'Staff member added successfully.');
    }
    public function edit(School $school, $staffId){
        $member = User::where('school_id', $school->id)->where('id', $staffId)->with('accounts')->firstOrFail();
        $roles = Role::whereNotIn('name', ['Admin', 'Super Admin'])->get();
        $school->load('accounts');
        return view('dashboard.staff.edit.index', compact('school', 'member', 'roles'));
    }

    public function update(UpdateStaffRequest $request){
        $validated = $request->validated();
        try{
            $user = User::findOrFail($validated['userId']);
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->phone = $validated['phone'];
            $user->gender = $validated['gender'];
            $user->department = $validated['department'];
            $user->save();
            $role = Role::findById($validated['role']);
            $user->syncRoles([$role]);

            // Handle permissions
            $selectedPermissions = $validated['permissions'] ?? [];

            $user->syncPermissions($selectedPermissions);
            // Sync accounts
            $user->accounts()->sync($validated['account_ids'] ?? []);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the staff member: ' . $e->getMessage())->withInput();
        }
        return redirect()->back()->with('success', 'Staff member updated successfully.');
    }

    public function toggleStatus(User $user){
        $user->active = !$user->active;
        $user->save();
        return redirect()->back()->with('success', 'User status updated successfully.');
    }
}
