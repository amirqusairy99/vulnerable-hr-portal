<?php

namespace App\Http\Controllers;

use App\Models\ExpenseClaim;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseClaimController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ExpenseClaim::with('user')->orderByDesc('created_at');

        if ($user->role === 'employee') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'manager') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhereHas('user', fn ($u) => $u->where('manager_id', $user->id));
            });
        }

        return view('claims.index', ['claims' => $query->paginate(15)->withQueryString()]);
    }

    public function create(): View
    {
        return view('claims.create', ['categories' => ExpenseClaim::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:'.implode(',', ExpenseClaim::CATEGORIES)],
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'receipt' => ['nullable', 'file'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        if ($request->hasFile('receipt')) {
            $file = $request->file('receipt');
            $name = $file->getClientOriginalName();
            $file->move(public_path('uploads'), $name);
            $data['receipt_path'] = 'uploads/'.$name;
        }

        ExpenseClaim::create($data);

        return redirect()->route('claims.index')->with('status', 'Claim submitted.');
    }

    public function show(ExpenseClaim $claim): View
    {
        return view('claims.show', ['claim' => $claim]);
    }

    public function decide(Request $request, ExpenseClaim $claim, string $decision): RedirectResponse
    {
        $this->authorize('decide', $claim);

        $data = $request->validate([
            'manager_comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $claim->update([
            'status' => $decision === 'approve' ? 'approved' : 'rejected',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
            'manager_comment' => $data['manager_comment'] ?? null,
        ]);

        return redirect()->route('approvals.index')->with('status', 'Claim updated.');
    }
}
