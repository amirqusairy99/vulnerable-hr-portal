<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayslipController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request): View
    {
        $query = Payslip::with('user')->orderByDesc('period');

        if ($request->user()->role === 'employee') {
            $query->where('user_id', $request->user()->id);
        }

        return view('payslips.index', ['payslips' => $query->paginate(15)->withQueryString()]);
    }

    public function show(Payslip $payslip): View
    {
        $this->authorize('view', $payslip);

        return view('payslips.show', ['payslip' => $payslip]);
    }
}
