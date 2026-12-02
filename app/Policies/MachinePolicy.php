<?php

namespace App\Policies;

use App\Models\Machine;
use App\Models\User;

class MachinePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Machine $machine): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function update(User $user, Machine $machine): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function delete(User $user, Machine $machine): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, Machine $machine): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, Machine $machine): bool
    {
        return $user->hasRole('admin');
    }
}