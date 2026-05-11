<?php

namespace App\Policies;

use App\Models\User;

class BasePolicy
{
    /**
     * Create a new policy instance.
     */
    protected string $permissionPrefix = '';
    protected function isSameSchool(User $user, $model): bool
    {
        if($user->hasRole(User::ROLE_ADMIN))
        {
            return true;
        }
        return $model->school_id == $user->school_id;
    }
    protected function check(User $user, string $action): bool
    {
        $permission = "{$this->permissionPrefix}.{$action}";
        return in_array($permission, $user->getDirectPermissions()->pluck('name')->toArray());
    }

    protected function checkAny(User $user, array $actions): bool
    {
        $permissions = array_map(fn($a) => "{$this->permissionPrefix}.{$a}", $actions);
        return count(array_intersect($permissions, $user->getDirectPermissions()->pluck('name')->toArray())) > 0;
    }
    public function viewAny(User $user): bool
    {
        return $this->checkAny($user, ['create', 'add', 'edit', 'delete', 'assign_students', 'email_parents', 'make_payments', 'edit_payments', 'allocate', 'delete']);
    }

    public function view(User $user, $model): bool
    {
        return $this->checkAny($user, ['create', 'add', 'edit', 'delete', 'assign_students', 'email_parents', 'make_payments', 'edit_payments', 'allocate', 'delete']) && $this->isSameSchool($user, $model);
    }

    public function create(User $user): bool
    {
        return $this->checkAny($user, ['add', 'create']);
    }

    public function update(User $user, $model): bool
    {
        return $this->checkAny($user, ['edit', 'update']) && $this->isSameSchool($user, $model);
    }

    public function delete(User $user, $model): bool
    {
        return $this->check($user, 'delete') && $this->isSameSchool($user, $model);
    }

}
