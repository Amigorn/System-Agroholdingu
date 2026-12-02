<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Task $task): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->hasRole('admin', 'manager')) {
            return true;
        }

        if ($user->hasRole('worker')) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, Task $task): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $user->hasRole('admin');
    }
}