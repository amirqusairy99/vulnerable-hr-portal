<x-layouts.guest title="Sign in — Northwind HR">
    <h1 class="text-[22px] font-semibold tracking-tight text-ink">Sign in</h1>
    <p class="mt-1 text-[13px] text-muted">Use your Northwind work account to continue.</p>

    @if (session('status'))
        <div class="mt-5"><x-alert tone="success">{{ session('status') }}</x-alert></div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4">
        @csrf
        <x-input label="Work email" name="email" type="email" :value="old('email')" required autocomplete="username" autofocus />

        <div>
            <label for="password" class="nw-label">Password</label>
            <div class="relative">
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="nw-input pr-10 @error('password') nw-input-error @enderror">
                <button type="button" data-password-toggle="password" aria-label="Show password"
                        class="absolute right-0 top-0 flex h-9 w-10 items-center justify-center text-muted hover:text-ink focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-8 10-8 10 8 10 8-3.5 8-10 8-10-8-10-8Z" /><circle cx="12" cy="12" r="3" /></svg>
                </button>
            </div>
            @error('password')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 text-[13px] text-muted">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded-[4px] border-input-line text-primary focus:ring-primary">
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="nw-link text-[13px]">Forgot password?</a>
        </div>

        <x-button type="submit" variant="primary" class="w-full">Sign in</x-button>
    </form>

    <p class="mt-8 border-t border-line pt-4 text-[11px] leading-relaxed text-muted">
        Authorised access only. Activity on this portal is logged and monitored.
    </p>
</x-layouts.guest>
