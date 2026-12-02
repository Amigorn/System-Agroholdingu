<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, Product $product): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function restore(User $user, Product $product): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return $user->hasRole('admin');
    }
}