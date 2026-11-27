<x-layouts.guest title="Reset password — Northwind HR">
    <div class="flex min-h-screen items-center justify-center bg-canvas px-4 py-12">
        <div class="w-full max-w-[380px]">
            <div class="mb-6 flex items-center justify-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-control bg-primary text-sm font-semibold text-white">N</span>
                <span class="text-lg font-semibold tracking-tight text-ink">Northwind</span>
            </div>

            <div class="nw-card p-6">
                <h1 class="text-lg font-semibold text-ink">Reset password</h1>
                <p class="mt-1 text-sm text-muted">Enter your work email and we will send a reset link.</p>

                @if (session('status'))
                    <div class="mt-4"><x-alert tone="success">{{ session('status') }}</x-alert></div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                    @csrf
                    <x-input label="Work email" name="email" type="email" :value="old('email')" required autocomplete="email" autofocus />
                    <x-button type="submit" variant="primary" class="w-full">Send reset link</x-button>
                </form>

                <p class="mt-4 text-sm"><a href="{{ route('login') }}" class="nw-link">Back to sign in</a></p>
            </div>
        </div>
    </div>
</x-layouts.guest>
