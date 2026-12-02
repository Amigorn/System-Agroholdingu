<?php

namespace App\Policies;

use App\Models\Harvest;
use App\Models\User;

class HarvestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Harvest $harvest): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'worker', 'manager');
    }

    public function update(User $user, Harvest $harvest): bool
    {
        return $user->hasRole('admin', 'worker', 'manager');
    }

    public function delete(User $user, Harvest $harvest): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, Harvest $harvest): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, Harvest $harvest): bool
    {
        return $user->hasRole('admin');
    }
}