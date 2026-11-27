<x-layouts.guest title="Choose a new password — Northwind HR">
    <div class="flex min-h-screen items-center justify-center bg-canvas px-4 py-12">
        <div class="w-full max-w-[380px]">
            <div class="mb-6 flex items-center justify-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-control bg-primary text-sm font-semibold text-white">N</span>
                <span class="text-lg font-semibold tracking-tight text-ink">Northwind</span>
            </div>

            <div class="nw-card p-6">
                <h1 class="text-lg font-semibold text-ink">Choose a new password</h1>
                <p class="mt-1 text-sm text-muted">Use at least eight characters.</p>

                <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <x-input label="Work email" name="email" type="email" :value="old('email', $email)" required autocomplete="email" />
                    <x-input label="New password" name="password" type="password" required autocomplete="new-password" />
                    <x-input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />
                    <x-button type="submit" variant="primary" class="w-full">Save password</x-button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.guest>
