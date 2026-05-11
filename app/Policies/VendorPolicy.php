<?php

namespace App\Policies;

use App\Models\User;

class VendorPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'vendors';
    /**
     * Create a new policy instance.
     */
    public function canView(User $user): bool
    {
        return $this->checkAny($user, ['add', 'edit', 'delete']);
    }
}
