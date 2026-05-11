<?php

namespace App\Policies;

use App\Models\User;

class InvoicePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'invoice';
    /**
     * Create a new policy instance.
     */
    public function canView(User $user): bool
    {
        return $this->checkAny($user, ['create', 'edit', 'delete', 'assign_students', 'email_parents']);
    }

    public function assign_students(User $user, $model): bool
    {
        return $this->check($user, 'assign_students') && $this->isSameSchool($user, $model);
    }
}
