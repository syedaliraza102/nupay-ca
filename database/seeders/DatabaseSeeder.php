<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call the role seeder first to create roles
         $this->call(RoleSeeder::class);

        // Seed admin default categories
         $this->call(CategorySeeder::class);

        // Then call the user seeder to create users and assign roles
         $this->call(UserSeeder::class);

        // Permission Seeder
        $this->call(PermissionsSeeder::class);

        // Backfill missing accountant per school
        $this->call(SchoolAdminBackfillSeeder::class);



    }
}
