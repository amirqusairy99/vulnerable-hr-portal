<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExpenseClaim;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function leave(Request $request): JsonResponse
    {
        $leave = LeaveRequest::with('user')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return response()->json(['data' => $leave]);
    }

    public function claims(Request $request): JsonResponse
    {
        $claims = ExpenseClaim::with('user')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return response()->json(['data' => $claims]);
    }

    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'department' => $user->department,
                'position' => $user->position,
                'role' => $user->role,
            ],
        ]);
    }

    public function payrollSummary(Request $request): JsonResponse
    {
        abort_unless($request->user()->isHr(), 403);

        return response()->json([
            'data' => [
                'employees' => User::where('role', 'employee')->count(),
                'monthly_gross' => \App\Models\Payslip::where('period', now()->subMonth()->format('Y-m'))->sum('gross'),
                'monthly_net' => \App\Models\Payslip::where('period', now()->subMonth()->format('Y-m'))->sum('net'),
            ],
        ]);
    }
}
