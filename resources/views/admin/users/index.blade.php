<x-layouts.app :title="'User management'" :breadcrumbs="['Administration', 'Users']">
    <x-slot:actions>
        <a href="{{ route('admin.users.create') }}" class="nw-btn-primary">Add user</a>
    </x-slot>
    <x-card>
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3 border-b border-line px-4 py-3">
            <div class="min-w-[220px] flex-1">
                <label for="q" class="nw-label">Search</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Name or email" class="nw-input">
            </div>
            <x-button type="submit">Filter</x-button>
        </form>
        @if($users->isEmpty())
            <x-empty-state title="No users found" />
        @else
            <div class="overflow-x-auto">
                <table class="nw-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Role</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="font-medium">{{ $user->name }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>{{ $user->department ?? '—' }}</td>
                                <td><x-badge :tone="$user->role === 'admin' ? 'info' : 'neutral'">{{ ucfirst($user->role) }}</x-badge></td>
                                <td class="text-right">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="nw-link">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Remove this user?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="nw-link ml-3 text-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$users" />
        @endif
    </x-card>
</x-layouts.app>
