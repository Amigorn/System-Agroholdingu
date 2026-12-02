<?php

namespace App\Policies;

use App\Models\TaskMachine;
use App\Models\User;

class TaskMachinePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, TaskMachine $taskMachine): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function update(User $user, TaskMachine $taskMachine): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function delete(User $user, TaskMachine $taskMachine): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function restore(User $user, TaskMachine $taskMachine): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    public function forceDelete(User $user, TaskMachine $taskMachine): bool
    {
        return $user->hasRole('admin');
    }
}