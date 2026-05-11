<?php

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('schools') || !Schema::hasTable('users')) {
            return;
        }

        $schools = School::query()->get();
        foreach ($schools as $school) {
            // Skip if an accountant already exists for this school
            $existing = User::where('school_id', $school->id)
                ->whereHas('roles', function ($q) {
                    $q->where('name', User::ROLE_SCHOOL_ADMIN);
                })->first();
            if ($existing) {
                continue;
            }

            // Build normalized email domain and password
            $slug = Str::slug((string) $school->name);
            $domain = str_replace('-', '', $slug).'.com';
            $email = 'accountant@'.$domain;
            $password = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $school->name)).'1234';

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => ($school->name ?: 'School').' Accountant',
                    'password' => Hash::make($password),
                    'school_id' => $school->id,
                ]
            );

            if (!$user->hasRole(User::ROLE_SCHOOL_ADMIN)) {
                $user->assignRole(User::ROLE_SCHOOL_ADMIN);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left blank - no destructive rollback for created users
    }
};


