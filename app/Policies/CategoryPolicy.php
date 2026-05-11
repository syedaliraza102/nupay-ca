<?php

namespace App\Policies;

use App\Models\User;

class CategoryPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'categories';
    /**
     * Create a new policy instance.
     */
    public function canView(User $user): bool
    {
        return $this->checkAny($user, ['add', 'edit', 'delete']);
    }

    public function update(User $user, $model): bool
    {
        return $this->checkAny($user, ['edit', 'update']) && $this->isSameSchool($user, $model) && !$user->hasRole(User::ROLE_ADMIN);
    }
}
