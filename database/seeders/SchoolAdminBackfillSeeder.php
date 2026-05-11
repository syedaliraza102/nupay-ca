<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchoolAdminBackfillSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::query()->get();

        foreach ($schools as $school) {

            // STEP 1: Assign direct permissions to old users
            $users = User::where('school_id', $school->id)->get();

            foreach ($users as $user) {

                // Get user's role
                $role = $user->roles()->first(); // assuming one role per user
                if (!$role) {
                    continue;
                }

                // Get permissions this role has
                $rolePermissions = $role->permissions->pluck('name')->toArray();

                // Assign the same permissions directly to the user
                // IMPORTANT: Use givePermissionTo (not sync!) so we don’t override existing ones
                $user->givePermissionTo($rolePermissions);
            }

            // STEP 2: Ensure one school admin exists
            $hasSchoolAdmin = User::where('school_id', $school->id)
                ->whereHas('roles', fn($q) => $q->where('name', User::ROLE_SCHOOL_ADMIN))
                ->exists();

            if (!$hasSchoolAdmin) {
                $school->ensureAdminUser();
            }
        }
    }
}


