<?php

namespace App\Providers;

use App\Models\ExpenseClaim;
use App\Models\LeaveRequest;
use App\Models\Payslip;
use App\Policies\ExpenseClaimPolicy;
use App\Policies\LeaveRequestPolicy;
use App\Policies\PayslipPolicy;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected array $policies = [
        LeaveRequest::class => LeaveRequestPolicy::class,
        ExpenseClaim::class => ExpenseClaimPolicy::class,
        Payslip::class => PayslipPolicy::class,
    ];

    public function boot(Gate $gate): void
    {
        foreach ($this->policies as $model => $policy) {
            $gate->policy($model, $policy);
        }
    }
}
