<x-layouts.app :title="'Dashboard'" :breadcrumbs="['Dashboard']">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach ($stats as $stat)
            <x-card>
                <div class="text-2xl font-semibold tracking-tight text-ink">{{ $stat['value'] }}</div>
                <div class="mt-1 text-[13px] text-muted">{{ $stat['label'] }}</div>
            </x-card>
        @endforeach
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2" header="Pending approvals">
            @if($pendingLeaves->isEmpty() && $pendingClaims->isEmpty())
                <x-empty-state title="Nothing pending" description="Requests waiting for review will appear here." />
            @else
                <div class="overflow-x-auto">
                    <table class="nw-table">
                        <thead><tr><th>Employee</th><th>Item</th><th>Submitted</th><th class="text-right">Review</th></tr></thead>
                        <tbody>
                            @foreach($pendingLeaves as $leave)
                                <tr>
                                    <td>{{ $leave->user->name }}</td>
                                    <td>{{ $leave->type }} leave · {{ $leave->days }} day(s)</td>
                                    <td class="text-muted">{{ $leave->created_at->format('d/m/Y') }}</td>
                                    <td class="text-right"><a href="{{ route('leave.show', $leave) }}" class="nw-link">Open</a></td>
                                </tr>
                            @endforeach
                            @foreach($pendingClaims as $claim)
                                <tr>
                                    <td>{{ $claim->user->name }}</td>
                                    <td>{{ $claim->title }} · RM {{ number_format($claim->amount, 2) }}</td>
                                    <td class="text-muted">{{ $claim->created_at->format('d/m/Y') }}</td>
                                    <td class="text-right"><a href="{{ route('claims.show', $claim) }}" class="nw-link">Open</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

        <x-card header="Recent activity">
            @forelse($activity as $item)
                <div class="border-b border-line py-2.5 last:border-0">
                    <a href="{{ $item['route'] }}" class="nw-link text-[13px]">{{ $item['label'] }}</a>
                    <p class="text-xs text-muted">{{ $item['date']->format('d/m/Y H:i') }}</p>
                </div>
            @empty
                <x-empty-state title="No recent activity" />
            @endforelse
        </x-card>
    </div>
</x-layouts.app>
