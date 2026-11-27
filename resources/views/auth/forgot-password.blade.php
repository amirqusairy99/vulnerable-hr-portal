<x-layouts.guest title="Reset password — Northwind HR">
    <h1 class="text-[22px] font-semibold tracking-tight text-ink">Reset password</h1>
    <p class="mt-1 text-[13px] text-muted">Enter your work email and we will send a reset link.</p>

    @if (session('status'))
        <div class="mt-5"><x-alert tone="success">{{ session('status') }}</x-alert></div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-4">
        @csrf
        <x-input label="Work email" name="email" type="email" :value="old('email')" required autocomplete="email" autofocus />
        <x-button type="submit" variant="primary" class="w-full">Send reset link</x-button>
    </form>

    <p class="mt-6 text-[13px]"><a href="{{ route('login') }}" class="nw-link">Back to sign in</a></p>
</x-layouts.guest>
