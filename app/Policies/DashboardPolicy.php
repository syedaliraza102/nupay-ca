<?php

namespace App\Policies;

use App\Models\User;

class DashboardPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'dashboard';

    /**
     * Custom method to check access to dashboard
     */
    public function access(User $user): bool
    {
        // Consider any of these permissions as valid for dashboard access
        return $this->checkAny($user, [
            'view_bank_balances',
            'access_transactions',
            'access_income',
            'access_expenses',
            'access_undeposited_funds',
        ]);
    }
    public function accessTransactions(User $user): bool
    {
        return $this->check($user, 'access_transactions');
    }
    public function accessIncome(User $user): bool
    {
        return $this->check($user, 'access_income');
    }
    public function accessExpenses(User $user): bool
    {
        return $this->check($user, 'access_expenses');
    }
    public function accessUndepositedFunds(User $user): bool
    {
        return $this->check($user, 'access_undeposited_funds');
    }
}
