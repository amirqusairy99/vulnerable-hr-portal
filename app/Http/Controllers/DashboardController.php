<?php

namespace App\Http\Controllers;

use App\Models\ExpenseClaim;
use App\Models\LeaveRequest;
use App\Models\Payslip;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $reportIds = $user->directReports()->pluck('id');

        $pendingLeaves = LeaveRequest::where('status', 'pending')
            ->when($user->role === 'employee', fn ($q) => $q->where('user_id', $user->id))
            ->when($user->role === 'manager', fn ($q) => $q->whereIn('user_id', $reportIds))
            ->orderByDesc('created_at')
            ->limit(5)
            ->with('user')
            ->get();

        $pendingClaims = ExpenseClaim::where('status', 'pending')
            ->when($user->role === 'employee', fn ($q) => $q->where('user_id', $user->id))
            ->when($user->role === 'manager', fn ($q) => $q->whereIn('user_id', $reportIds))
            ->orderByDesc('created_at')
            ->limit(5)
            ->with('user')
            ->get();

        $stats = match ($user->role) {
            'admin' => [
                ['label' => 'Active employees', 'value' => User::where('role', 'employee')->count()],
                ['label' => 'Departments', 'value' => User::distinct('department')->count('department')],
                ['label' => 'Claims this month', 'value' => ExpenseClaim::whereMonth('created_at', now()->month)->count()],
            ],
            'hr' => [
                ['label' => 'Employees', 'value' => User::where('role', 'employee')->count()],
                ['label' => 'Pending leave', 'value' => LeaveRequest::where('status', 'pending')->count()],
                ['label' => 'Pending claims', 'value' => ExpenseClaim::where('status', 'pending')->count()],
            ],
            'manager' => [
                ['label' => 'Direct reports', 'value' => $reportIds->count()],
                ['label' => 'Pending leave', 'value' => LeaveRequest::where('status', 'pending')->whereIn('user_id', $reportIds)->count()],
                ['label' => 'Pending claims', 'value' => ExpenseClaim::where('status', 'pending')->whereIn('user_id', $reportIds)->count()],
            ],
            default => [
                ['label' => 'Leave remaining', 'value' => $user->leaveBalances()->where('year', now()->year)->first()?->remaining() ?? 0],
                ['label' => 'Open requests', 'value' => LeaveRequest::where('user_id', $user->id)->where('status', 'pending')->count()],
                ['label' => 'Payslips', 'value' => Payslip::where('user_id', $user->id)->count()],
            ],
        };

        $activity = collect()
            ->merge($pendingLeaves->map(fn ($r) => ['label' => $r->user->name.' — '.$r->type.' leave', 'date' => $r->created_at, 'route' => route('leave.show', $r)]))
            ->merge($pendingClaims->map(fn ($c) => ['label' => $c->user->name.' — '.$c->title, 'date' => $c->created_at, 'route' => route('claims.show', $c)]))
            ->sortByDesc('date')
            ->take(6);

        return view('dashboard', compact('stats', 'pendingLeaves', 'pendingClaims', 'activity'));
    }
}
