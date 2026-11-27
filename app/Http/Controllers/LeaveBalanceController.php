<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveBalanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('leave.balance', [
            'balance' => $user->leaveBalances()->where('year', now()->year)->first(),
            'history' => $user->leaveRequests()->orderByDesc('created_at')->limit(10)->get(),
        ]);
    }
}
