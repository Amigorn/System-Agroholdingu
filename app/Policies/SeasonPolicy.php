<?php

namespace App\Policies;

use App\Models\Season;
use App\Models\User;

class SeasonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Season $season): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function update(User $user, Season $season): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function delete(User $user, Season $season): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, Season $season): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, Season $season): bool
    {
        return $user->hasRole('admin');
    }
}