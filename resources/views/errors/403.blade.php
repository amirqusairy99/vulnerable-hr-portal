<x-layouts.guest title="Access denied — Northwind HR">
    <div class="flex min-h-screen items-center justify-center bg-canvas px-4">
        <div class="nw-card w-full max-w-md p-8 text-center">
            <p class="text-sm font-semibold text-primary">403</p>
            <h1 class="mt-2 text-lg font-semibold text-ink">Access denied</h1>
            <p class="mt-2 text-sm text-muted">You do not have permission to view this page.</p>
            <div class="mt-6"><a href="{{ route('dashboard') }}" class="nw-btn-primary">Go to dashboard</a></div>
        </div>
    </div>
</x-layouts.guest>
