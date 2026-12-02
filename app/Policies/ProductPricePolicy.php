<?php

namespace App\Policies;

use App\Models\ProductPrice;
use App\Models\User;

class ProductPricePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function view(User $user, ProductPrice $productPrice): bool
    {
        return $user->hasRole('admin', 'manager', 'worker', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function update(User $user, ProductPrice $productPrice): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function delete(User $user, ProductPrice $productPrice): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function restore(User $user, ProductPrice $productPrice): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function forceDelete(User $user, ProductPrice $productPrice): bool
    {
        return $user->hasRole('admin');
    }
}