<?php

namespace App\Policies;

use App\Models\ExpenseClaim;
use App\Models\User;

class ExpenseClaimPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ExpenseClaim $claim): bool
    {
        if ($claim->user_id === $user->id) {
            return true;
        }

        if ($user->role === 'hr' || $user->isAdmin()) {
            return true;
        }

        return $user->role === 'manager' && $claim->user->manager_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'employee';
    }

    public function update(User $user, ExpenseClaim $claim): bool
    {
        return $claim->user_id === $user->id && $claim->status === 'draft';
    }

    public function delete(User $user, ExpenseClaim $claim): bool
    {
        return $claim->user_id === $user->id && in_array($claim->status, ['draft', 'pending'], true);
    }

    public function decide(User $user, ExpenseClaim $claim): bool
    {
        return $user->role === 'manager' && $claim->user->manager_id === $user->id && $claim->status === 'pending';
    }
}
