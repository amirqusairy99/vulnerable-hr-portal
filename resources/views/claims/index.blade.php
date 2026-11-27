<x-layouts.app :title="'Expense claims'" :breadcrumbs="['My workspace', 'Expense claims']">
    <x-slot:actions>
        @if(auth()->user()->role === 'employee')
            <a href="{{ route('claims.create') }}" class="nw-btn-primary">New claim</a>
        @endif
    </x-slot>
    <x-card>
        @if($claims->isEmpty())
            <x-empty-state title="No expense claims" description="Submitted claims will appear here." />
        @else
            <div class="overflow-x-auto">
                <table class="nw-table">
                    <thead><tr><th>Claim</th><th>Employee</th><th>Category</th><th class="text-right">Amount</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach($claims as $claim)
                            <tr>
                                <td><a href="{{ route('claims.show', $claim) }}" class="nw-link font-medium">{{ $claim->title }}</a></td>
                                <td>{{ $claim->user->name }}</td>
                                <td>{{ $claim->category }}</td>
                                <td class="text-right font-medium">RM {{ number_format($claim->amount, 2) }}</td>
                                <td><x-status-badge :status="$claim->status" /></td>
                                <td class="text-muted">{{ $claim->expense_date->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$claims" />
        @endif
    </x-card>
</x-layouts.app>
