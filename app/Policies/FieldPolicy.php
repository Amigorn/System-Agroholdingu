<?php

namespace App\Policies;

use App\Models\Field;
use App\Models\User;

class FieldPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Field $field): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function update(User $user, Field $field): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function delete(User $user, Field $field): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, Field $field): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, Field $field): bool
    {
        return $user->hasRole('admin');
    }
}