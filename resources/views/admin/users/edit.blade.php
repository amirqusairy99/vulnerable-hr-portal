<x-layouts.app :title="'Edit user'" :breadcrumbs="['Administration', 'Users', $user->name]">
    <x-card>
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf @method('PATCH')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-input label="Full name" name="name" :value="old('name', $user->name)" required />
                <x-input label="Work email" name="email" type="email" :value="old('email', $user->email)" required />
                <div>
                    <label for="role" class="nw-label">Role <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="nw-input @error('role') nw-input-error @enderror" required>
                        @foreach($roles as $role)<option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>@endforeach
                    </select>
                    @error('role')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <x-input label="Department" name="department" :value="old('department', $user->department)" />
                <x-input label="Position" name="position" :value="old('position', $user->position)" />
                <div>
                    <label for="manager_id" class="nw-label">Reports to</label>
                    <select id="manager_id" name="manager_id" class="nw-input">
                        <option value="">—</option>
                        @foreach($managers as $id => $name)<option value="{{ $id }}" @selected(old('manager_id', $user->manager_id) == $id)>{{ $name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <a href="{{ route('admin.users.index') }}" class="nw-btn-secondary">Cancel</a>
                <x-button type="submit" variant="primary">Save changes</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
