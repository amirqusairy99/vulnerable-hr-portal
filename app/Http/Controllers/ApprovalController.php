<?php

namespace App\Http\Controllers;

use App\Models\ExpenseClaim;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isManager(), 403);

        $reportIds = $user->directReports()->pluck('id');

        $leaves = LeaveRequest::with('user')
            ->where('status', 'pending')
            ->where(function ($query) use ($reportIds, $user) {
                $query->whereIn('user_id', $reportIds);
                if ($user->isHr()) {
                    $query->orWhere('user_id', '!=', $user->id);
                }
            })
            ->orderBy('created_at')
            ->get();

        $claims = ExpenseClaim::with('user')
            ->where('status', 'pending')
            ->where(function ($query) use ($reportIds, $user) {
                $query->whereIn('user_id', $reportIds);
                if ($user->isHr()) {
                    $query->orWhere('user_id', '!=', $user->id);
                }
            })
            ->orderBy('created_at')
            ->get();

        return view('approvals.index', compact('leaves', 'claims'));
    }
}
