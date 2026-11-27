<x-layouts.app :title="'Employee directory'" :breadcrumbs="['People', 'Employee directory']">
    <x-card>
        <form method="GET" action="{{ route('directory.index') }}" class="flex flex-wrap items-end gap-3 border-b border-line px-4 py-3">
            <div class="min-w-[220px] flex-1">
                <label for="q" class="nw-label">Search</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Name, email, department or position" class="nw-input">
            </div>
            <div class="w-48">
                <label for="department" class="nw-label">Department</label>
                <select id="department" name="department" class="nw-input">
                    <option value="">All departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department }}" @selected(request('department') === $department)>{{ $department }}</option>
                    @endforeach
                </select>
            </div>
            <x-button type="submit">Filter</x-button>
            <a href="{{ route('directory.index') }}" class="nw-btn-secondary">Clear</a>
        </form>

        @if($users->isEmpty())
            <x-empty-state title="No employees found" description="Adjust the search or filter criteria." />
        @else
            <div class="overflow-x-auto">
                <table class="nw-table">
                    <thead>
                        <tr>
                            @foreach(['name' => 'Name', 'position' => 'Position', 'department' => 'Department', 'email' => 'Email', 'hire_date' => 'Hire date'] as $key => $label)
                                <th>
                                    <a href="{{ route('directory.index', array_merge(request()->query(), ['sort' => $key, 'direction' => ($sort === $key && $direction === 'asc') ? 'desc' : 'asc'])) }}" class="nw-link">
                                        {{ $label }} @if($sort === $key) {{ $direction === 'asc' ? '↑' : '↓' }} @endif
                                    </a>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td><a href="{{ route('directory.show', $user) }}" class="nw-link font-medium">{{ $user->name }}</a></td>
                                <td>{{ $user->position ?? '—' }}</td>
                                <td>{{ $user->department ?? '—' }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>{{ $user->hire_date?->format('d/m/Y') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$users" />
        @endif
    </x-card>
</x-layouts.app>
