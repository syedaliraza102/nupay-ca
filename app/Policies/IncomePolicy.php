<?php

namespace App\Policies;

use App\Models\User;

class IncomePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'income';
    /**
     * Create a new policy instance.
     */
    public function canView(User $user): bool
    {
        return $this->checkAny($user, ['add', 'allocate', 'edit', 'delete']);
    }
    public function canAllocate(User $user): bool
    {
        return $this->check($user, 'allocate');
    }
}
