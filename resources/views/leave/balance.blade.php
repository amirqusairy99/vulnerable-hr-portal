<x-layouts.app :title="'Leave balance'" :breadcrumbs="['My workspace', 'Leave balance']">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card header="Annual leave — {{ now()->year }}">
            @if($balance)
                <div class="text-2xl font-semibold text-ink">{{ $balance->remaining() }}</div>
                <p class="mt-1 text-sm text-muted">days remaining</p>
                <dl class="mt-4 space-y-2 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-muted">Entitlement</dt><dd class="font-medium">{{ $balance->annual }} days</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">Used</dt><dd class="font-medium">{{ $balance->used }} days</dd></div>
                </dl>
            @else
                <x-empty-state title="No balance on record" description="Contact HR if this looks incorrect." />
            @endif
        </x-card>

        <x-card class="lg:col-span-2" header="Recent requests">
            @forelse($history as $request)
                <div class="flex items-center justify-between border-b border-line py-2.5 last:border-0">
                    <div>
                        <a href="{{ route('leave.show', $request) }}" class="nw-link font-medium">{{ $request->type }}</a>
                        <p class="text-xs text-muted">{{ $request->start_date->format('d/m/Y') }} – {{ $request->end_date->format('d/m/Y') }}</p>
                    </div>
                    <x-status-badge :status="$request->status" />
                </div>
            @empty
                <x-empty-state title="No leave requests" />
            @endforelse
        </x-card>
    </div>
</x-layouts.app>
