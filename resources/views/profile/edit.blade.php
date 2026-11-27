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
                    <x-input label="Avatar" name="avatar" type="file" />
                    <div>
                        <span class="nw-label">Department</span>
                        <p class="py-2 text-sm text-muted">{{ $user->department ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="nw-label">Position</span>
                        <p class="py-2 text-sm text-muted">{{ $user->position ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="nw-label">Reports to</span>
                        <p class="py-2 text-sm text-muted">{{ $user->manager?->name ?? '—' }}</p>
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-line pt-4">
                    <x-button type="submit" variant="primary">Save changes</x-button>
                </div>
            </form>
        </x-card>

        <x-card header="Account">
            <dl class="space-y-3 text-sm">
                <div><dt class="text-muted">Role</dt><dd class="mt-0.5 font-medium capitalize">{{ $user->role }}</dd></div>
                <div><dt class="text-muted">Employee since</dt><dd class="mt-0.5 font-medium">{{ $user->hire_date?->format('d/m/Y') ?? '—' }}</dd></div>
                <div>
                    <dt class="text-muted">Avatar</dt>
                    <dd class="mt-2 flex items-center gap-3">
                        @if($user->avatar_path)
                            <img src="/{{ $user->avatar_path }}" alt="Avatar" class="h-12 w-12 rounded-full object-cover">
                        @else
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-soft text-base font-semibold text-primary">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                        <span class="text-xs text-muted">Profile photo</span>
                    </dd>
                </div>
            </dl>
        </x-card>
    </div>
</x-layouts.app>
