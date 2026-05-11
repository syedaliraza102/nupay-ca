<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------------------
        // 1. Define All Permissions
        // -----------------------------
        $permissions = [

            // Dashboard
            'dashboard.view_bank_balances',
            'dashboard.access_transactions',
            'dashboard.access_income',
            'dashboard.access_expenses',
            'dashboard.access_undeposited_funds',

            // Invoice
            'invoice.create',
            'invoice.edit',
            'invoice.delete',
            'invoice.assign_students',
            'invoice.email_parents',

            // Student Profiles
            'student_profiles.make_payments',
            'student_profiles.edit_payments',

            // Income
            'income.add',
            'income.allocate',
            'income.edit',
            'income.delete',

            // Expense
            'expense.add',
            'expense.allocate',
            'expense.edit',
            'expense.delete',

            // Vendors
            'vendors.add',
            'vendors.edit',
            'vendors.delete',

            // Categories
            'categories.add',
            'categories.edit',
            'categories.delete',
        ];


        // -----------------------------
        // 2. Create Permissions
        // -----------------------------
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }


        // -----------------------------
        // 3. Create School Admin Role
        // -----------------------------
        $role = Role::firstOrCreate(['name' => User::ROLE_SCHOOL_ADMIN]);

        // Assign ALL permissions to School Admin
        $role->syncPermissions(Permission::all());
    }
}
