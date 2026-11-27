<x-layouts.app :title="'Leave requests'" :breadcrumbs="['My workspace', 'Leave requests']">
    @if(auth()->user()->role === 'employee')
        <x-slot:actions>
            <a href="{{ route('leave.create') }}" class="nw-btn-primary">New request</a>
        </x-slot>
    @endif
    <x-card>
        @if($requests->isEmpty())
            <x-empty-state title="No leave requests" description="Leave requests will appear here once submitted." />
        @else
            <div class="overflow-x-auto">
                <table class="nw-table">
                    <thead><tr><th>Employee</th><th>Type</th><th>Period</th><th>Days</th><th>Status</th><th>Submitted</th></tr></thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td><a href="{{ route('leave.show', $request) }}" class="nw-link font-medium">{{ $request->user->name }}</a></td>
                                <td>{{ $request->type }}</td>
                                <td>{{ $request->start_date->format('d/m/Y') }} – {{ $request->end_date->format('d/m/Y') }}</td>
                                <td>{{ $request->days }}</td>
                                <td><x-status-badge :status="$request->status" /></td>
                                <td class="text-muted">{{ $request->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$requests" />
        @endif
    </x-card>
</x-layouts.app>
