<x-layouts.guest title="Server error — Northwind HR">
    <div class="flex min-h-screen items-center justify-center bg-canvas px-4">
        <div class="nw-card w-full max-w-md p-8 text-center">
            <p class="text-sm font-semibold text-primary">500</p>
            <h1 class="mt-2 text-lg font-semibold text-ink">Something went wrong</h1>
            <p class="mt-2 text-sm text-muted">The request could not be completed. Try again shortly.</p>
            <div class="mt-6"><a href="{{ route('dashboard') }}" class="nw-btn-primary">Go to dashboard</a></div>
        </div>
    </div>
</x-layouts.guest>
