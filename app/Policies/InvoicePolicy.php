<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'warehouseman');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin', 'manager', 'warehouseman');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function restore(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin', 'warehouseman');
    }

    public function forceDelete(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin');
    }
}