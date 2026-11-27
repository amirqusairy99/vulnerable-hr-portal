<?php

namespace App\Policies;

use App\Models\Payslip;
use App\Models\User;

class PayslipPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Payslip $payslip): bool
    {
        return $payslip->user_id === $user->id || $user->role === 'hr' || $user->isAdmin();
    }
}
