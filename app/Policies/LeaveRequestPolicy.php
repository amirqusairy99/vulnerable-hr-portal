<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, LeaveRequest $request): bool
    {
        if ($request->user_id === $user->id) {
            return true;
        }

        if ($user->role === 'hr' || $user->isAdmin()) {
            return true;
        }

        return $user->role === 'manager' && $request->user->manager_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'employee';
    }

    public function update(User $user, LeaveRequest $request): bool
    {
        return $request->user_id === $user->id && $request->status === 'pending';
    }

    public function delete(User $user, LeaveRequest $request): bool
    {
        return $request->user_id === $user->id && $request->status === 'pending';
    }

    public function decide(User $user, LeaveRequest $request): bool
    {
        return $user->role === 'manager' && $request->user->manager_id === $user->id && $request->status === 'pending';
    }
}
