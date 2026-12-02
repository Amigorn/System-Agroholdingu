<?php

namespace App\Policies;

use App\Models\Resource;
use App\Models\User;

class ResourcePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager','worker', 'warehouseman');
    }

    public function view(User $user, Resource $resource): bool
    {
        return $user->hasRole('admin', 'manager','worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'warehouseman');
    }

    public function update(User $user, Resource $resource): bool
    {
        return $user->hasRole('admin', 'manager', 'warehouseman');
    }

    public function delete(User $user, Resource $resource): bool
    {
        return $user->hasRole('admin', 'manager', 'warehouseman');
    }

    public function restore(User $user, Resource $resource): bool
    {
        return $user->hasRole('admin', 'manager', 'warehouseman');
    }

    public function forceDelete(User $user, Resource $resource): bool
    {
        return $user->hasRole('admin');
    }
}