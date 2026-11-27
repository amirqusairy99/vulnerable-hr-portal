<x-layouts.app :title="'Leave request #'.$leave->id" :breadcrumbs="['My workspace', 'Leave requests', '#'.$leave->id]">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2" header="Request details">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                @foreach([
                    'Employee' => $leave->user->name,
                    'Leave type' => $leave->type,
                    'Start date' => $leave->start_date->format('d/m/Y'),
                    'End date' => $leave->end_date->format('d/m/Y'),
                    'Days' => $leave->days,
                    'Reason' => $leave->reason,
                    'Submitted' => $leave->created_at->format('d/m/Y H:i'),
                    'Decided by' => $leave->decider?->name ?? '—',
                ] as $label => $value)
                    <div><dt class="text-muted">{{ $label }}</dt><dd class="mt-0.5 font-medium text-ink">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </x-card>

        <div class="space-y-4">
            <x-card header="Status">
                <x-status-badge :status="$leave->status" />
                @if($leave->decided_at)<p class="mt-3 text-xs text-muted">Updated {{ $leave->decided_at->format('d/m/Y H:i') }}</p>@endif

                @can('decide', $leave)
                    <div class="mt-4 space-y-3 border-t border-line pt-4">
                        <form method="POST" action="{{ route('leave.decide', [$leave, 'approve']) }}">
                            @csrf
                            <input type="hidden" name="manager_comment" value="{{ old('manager_comment') }}">
                            <x-button type="submit" variant="primary" class="w-full">Approve</x-button>
                        </form>
                        <form method="POST" action="{{ route('leave.decide', [$leave, 'reject']) }}">
                            @csrf
                            <input type="hidden" name="manager_comment" value="{{ old('manager_comment') }}">
                            <x-button type="submit" variant="secondary" class="w-full">Reject</x-button>
                        </form>
                        <form method="POST" action="{{ route('leave.decide', [$leave, 'reject']) }}">
                            @csrf
                            <label class="nw-label" for="comment">Comment</label>
                            <textarea id="comment" name="manager_comment" rows="3" class="nw-input">{{ old('manager_comment') }}</textarea>
                            <x-button type="submit" class="mt-2 w-full">Reject with comment</x-button>
                        </form>
                    </div>
                @endcan
            </x-card>

            <x-card header="Comments">
                @if($leave->manager_comment)
                    <p class="whitespace-pre-line text-sm text-ink">{!! $leave->manager_comment !!}</p>
                @else
                    <p class="text-sm text-muted">No comments yet.</p>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>
