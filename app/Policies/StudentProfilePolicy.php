<?php

namespace App\Policies;

use App\Models\User;

class StudentProfilePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'student_profiles';
    /**
     * Create a new policy instance.
     */
    public function makePayment(User $user, $model = null): bool
    {
        return $this->check($user, 'make_payments') && $this->isSameSchool($user, $model);
    }
    public function editPayment(User $user){
        return $this->check($user, 'edit_payments');
    }
    public function view(User $user, $model): bool
    {
        return $this->isSameSchool($user, $model);
    }
}
