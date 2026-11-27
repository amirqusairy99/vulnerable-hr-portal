<x-layouts.guest title="Sign in — Northwind HR">
    <div class="flex min-h-screen items-center justify-center bg-canvas px-4 py-12">
        <div class="w-full max-w-[380px]">
            <div class="mb-6 flex items-center justify-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-control bg-primary text-sm font-semibold text-white">N</span>
                <span class="text-lg font-semibold tracking-tight text-ink">Northwind</span>
            </div>

            <div class="nw-card p-6">
                <h1 class="text-lg font-semibold text-ink">Sign in</h1>
                <p class="mt-1 text-sm text-muted">Northwind Holdings Sdn Bhd — HR Portal</p>

                @if (session('status'))
                    <div class="mt-4"><x-alert tone="success">{{ session('status') }}</x-alert></div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf
                    <x-input label="Work email" name="email" type="email" :value="old('email')" required autocomplete="username" autofocus />
                    <x-input label="Password" name="password" type="password" required autocomplete="current-password" />

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-sm text-muted">
                            <input type="checkbox" name="remember" class="rounded border-line text-primary focus:ring-primary">
                            Remember me
                        </label>
                        <a href="{{ route('password.request') }}" class="nw-link text-sm">Forgot password?</a>
                    </div>

                    <x-button type="submit" variant="primary" class="w-full">Sign in</x-button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-muted">Northwind HR Portal · v1.0.0</p>
        </div>
    </div>
</x-layouts.guest>
