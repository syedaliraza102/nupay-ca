<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@nupay.com',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('MAnkLs6&XCAEa69a'),
            ],
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'school_id' => null,
                ]
            );

            if (!$user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }
        }
    }
}
