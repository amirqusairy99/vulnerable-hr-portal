<x-layouts.guest title="Choose a new password — Northwind HR">
    <h1 class="text-[22px] font-semibold tracking-tight text-ink">Choose a new password</h1>
    <p class="mt-1 text-[13px] text-muted">Use at least eight characters.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-7 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-input label="Work email" name="email" type="email" :value="old('email', $email)" required autocomplete="email" />

        <div>
            <label for="password" class="nw-label">New password</label>
            <div class="relative">
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="nw-input pr-10 @error('password') nw-input-error @enderror">
                <button type="button" data-password-toggle="password" aria-label="Show password"
                        class="absolute right-0 top-0 flex h-9 w-10 items-center justify-center text-muted hover:text-ink focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-8 10-8 10 8 10 8-3.5 8-10 8-10-8-10-8Z" /><circle cx="12" cy="12" r="3" /></svg>
                </button>
            </div>
            @error('password')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
        </div>

        <x-input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />
        <x-button type="submit" variant="primary" class="w-full">Save password</x-button>
    </form>
</x-layouts.guest>
