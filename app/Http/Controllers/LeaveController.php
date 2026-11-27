<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LeaveController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = LeaveRequest::with('user')->orderByDesc('created_at');

        if ($user->role === 'employee') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'manager') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhereHas('user', fn ($u) => $u->where('manager_id', $user->id));
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('leave.index', ['requests' => $requests]);
    }

    public function create(): View
    {
        return view('leave.create', ['types' => LeaveRequest::TYPES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:'.implode(',', LeaveRequest::TYPES)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['required', 'integer', 'min:1', 'max:60'],
            'reason' => ['required', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $name = $file->getClientOriginalName();
            $file->move(public_path('uploads'), $name);
            $data['attachment_path'] = 'uploads/'.$name;
        }

        LeaveRequest::create($data);

        return redirect()->route('leave.index')->with('status', 'Leave request submitted.');
    }

    public function show(LeaveRequest $leave): View
    {
        $this->authorize('view', $leave);

        return view('leave.show', ['leave' => $leave]);
    }

    public function decide(Request $request, LeaveRequest $leave, string $decision): RedirectResponse
    {
        $this->authorize('decide', $leave);

        $data = $request->validate([
            'manager_comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $leave->update([
            'status' => $decision === 'approve' ? 'approved' : 'rejected',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
            'manager_comment' => $data['manager_comment'] ?? null,
        ]);

        return redirect()->route('approvals.index')->with('status', 'Leave request updated.');
    }
}
