<x-layouts.app :title="'Profile'" :breadcrumbs="['Profile']">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2" header="Personal details">
            @if (session('status') === 'profile-updated')
                <div class="mb-4"><x-alert tone="success">Profile updated.</x-alert></div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-input label="Full name" name="name" :value="$user->name" required />
                    <x-input label="Work email" name="email" type="email" :value="$user->email" required />
                    <x-input label="Phone" name="phone" :value="$user->phone" />
                </div>
                <div class="flex justify-end gap-2 border-t border-line pt-4">
                    <x-button type="submit" variant="primary">Save changes</x-button>
                </div>
            </form>
        </x-card>

        <div class="space-y-4">
            <x-card header="Account">
                <div class="flex items-center gap-3 border-b border-line pb-4">
                    @if($user->avatar_path)
                        <img src="/{{ $user->avatar_path }}" alt="Avatar" class="h-12 w-12 rounded-full object-cover">
                    @else
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-soft text-base font-semibold text-primary">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                    <div class="min-w-0 leading-tight">
                        <div class="truncate text-[13px] font-medium text-ink">{{ $user->name }}</div>
                        <div class="truncate text-[11px] text-muted">{{ $user->email }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-4" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <x-input label="Profile photo" name="avatar" type="file" :help="'JPG, PNG or PDF. Maximum 2 MB.'" />
                    <div class="mt-3 flex justify-end">
                        <x-button type="submit">Upload</x-button>
                    </div>
                </form>

                <dl class="mt-4 space-y-3 border-t border-line pt-4 text-[13px]">
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Role</dt><dd class="font-medium capitalize">{{ $user->role }}</dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Department</dt><dd class="font-medium">{{ $user->department ?? '—' }}</dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Position</dt><dd class="text-right font-medium">{{ $user->position ?? '—' }}</dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Reports to</dt><dd class="text-right font-medium">{{ $user->manager?->name ?? '—' }}</dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Employee since</dt><dd class="font-medium tabular-nums">{{ $user->hire_date?->format('d/m/Y') ?? '—' }}</dd></div>
                </dl>
            </x-card>
        </div>
    </div>
</x-layouts.app>
