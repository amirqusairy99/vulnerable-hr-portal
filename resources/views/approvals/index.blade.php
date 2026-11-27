<x-layouts.app :title="'Pending approvals'" :breadcrumbs="['Approvals', 'Pending approvals']">
    <div class="space-y-4">
        <x-card header="Leave requests">
            @if($leaves->isEmpty())
                <x-empty-state title="No leave requests pending" description="Requests from your direct reports will appear here." />
            @else
                <div class="overflow-x-auto">
                    <table class="nw-table">
                        <thead><tr><th>Employee</th><th>Type</th><th>Period</th><th>Days</th><th class="text-right">Action</th></tr></thead>
                        <tbody>
                            @foreach($leaves as $leave)
                                <tr>
                                    <td><a href="{{ route('leave.show', $leave) }}" class="nw-link font-medium">{{ $leave->user->name }}</a></td>
                                    <td>{{ $leave->type }}</td>
                                    <td>{{ $leave->start_date->format('d/m/Y') }} – {{ $leave->end_date->format('d/m/Y') }}</td>
                                    <td>{{ $leave->days }}</td>
                                    <td class="text-right"><a href="{{ route('leave.show', $leave) }}" class="nw-link">Review</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

        <x-card header="Expense claims">
            @if($claims->isEmpty())
                <x-empty-state title="No claims pending" description="Claims from your direct reports will appear here." />
            @else
                <div class="overflow-x-auto">
                    <table class="nw-table">
                        <thead><tr><th>Employee</th><th>Claim</th><th>Category</th><th class="text-right">Amount</th><th class="text-right">Action</th></tr></thead>
                        <tbody>
                            @foreach($claims as $claim)
                                <tr>
                                    <td><a href="{{ route('claims.show', $claim) }}" class="nw-link font-medium">{{ $claim->user->name }}</a></td>
                                    <td>{{ $claim->title }}</td>
                                    <td>{{ $claim->category }}</td>
                                    <td class="text-right">RM {{ number_format($claim->amount, 2) }}</td>
                                    <td class="text-right"><a href="{{ route('claims.show', $claim) }}" class="nw-link">Review</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>
