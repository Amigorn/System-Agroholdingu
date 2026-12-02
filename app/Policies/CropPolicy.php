<?php

namespace App\Policies;

use App\Models\Crop;
use App\Models\User;

class CropPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Crop $crop): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function update(User $user, Crop $crop): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function delete(User $user, Crop $crop): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, Crop $crop): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, Crop $crop): bool
    {
        return $user->hasRole('admin');
    }
}