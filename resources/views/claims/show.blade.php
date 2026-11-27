<x-layouts.app :title="'Claim #'.$claim->id" :breadcrumbs="['My workspace', 'Expense claims', '#'.$claim->id]">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2" header="Claim details">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                @foreach([
                    'Employee' => $claim->user->name,
                    'Title' => $claim->title,
                    'Category' => $claim->category,
                    'Amount' => 'RM '.number_format($claim->amount, 2),
                    'Expense date' => $claim->expense_date->format('d/m/Y'),
                    'Description' => $claim->description ?: '—',
                    'Submitted' => $claim->created_at->format('d/m/Y H:i'),
                    'Decided by' => $claim->decider?->name ?? '—',
                ] as $label => $value)
                    <div><dt class="text-muted">{{ $label }}</dt><dd class="mt-0.5 font-medium text-ink">{{ $value }}</dd></div>
                @endforeach
            </dl>
            @if($claim->receipt_path)
                <div class="mt-4 border-t border-line pt-4">
                    <a href="{{ Storage::url($claim->receipt_path) }}" target="_blank" class="nw-link text-sm">View receipt</a>
                </div>
            @endif
        </x-card>

        <div class="space-y-4">
            <x-card header="Status">
                <x-status-badge :status="$claim->status" />
                @if($claim->decided_at)<p class="mt-3 text-xs text-muted">Updated {{ $claim->decided_at->format('d/m/Y H:i') }}</p>@endif

                @can('decide', $claim)
                    <div class="mt-4 space-y-3 border-t border-line pt-4">
                        <form method="POST" action="{{ route('claims.decide', [$claim, 'approve']) }}">
                            @csrf
                            <x-button type="submit" variant="primary" class="w-full">Approve</x-button>
                        </form>
                        <form method="POST" action="{{ route('claims.decide', [$claim, 'reject']) }}">
                            @csrf
                            <label class="nw-label" for="comment">Comment</label>
                            <textarea id="comment" name="manager_comment" rows="3" class="nw-input">{{ old('manager_comment') }}</textarea>
                            <x-button type="submit" class="mt-2 w-full">Reject with comment</x-button>
                        </form>
                    </div>
                @endcan
            </x-card>

            <x-card header="Comments">
                @if($claim->manager_comment)
                    <p class="whitespace-pre-line text-sm text-ink">{{ $claim->manager_comment }}</p>
                @else
                    <p class="text-sm text-muted">No comments yet.</p>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>
