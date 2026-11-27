@php
    $role = auth()->user()->role;
    $nav = [
        ['label' => 'Overview', 'items' => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z'],
        ]],
    ];

    if (in_array($role, ['employee', 'manager', 'hr', 'admin'], true)) {
        $nav[] = ['label' => 'My workspace', 'items' => [
            ['label' => 'Leave requests', 'route' => 'leave.index', 'icon' => 'M5 4h14v16H5V4Zm3 4h8M8 12h8M8 16h5'],
            ['label' => 'Expense claims', 'route' => 'claims.index', 'icon' => 'M4 6h16v12H4V6Zm0 4h16M8 15h4'],
            ['label' => 'Payslips', 'route' => 'payslips.index', 'icon' => 'M6 3h12v18l-3-2-3 2-3-2-3 2V3Zm3 5h6M9 12h6'],
        ]];
    }

    if (in_array($role, ['hr', 'admin'], true)) {
        $nav[] = ['label' => 'People & reports', 'items' => [
            ['label' => 'Employee directory', 'route' => 'directory.index', 'icon' => 'M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m14-12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm6 12v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
            ['label' => 'Reports', 'route' => 'reports.index', 'icon' => 'M4 20V10m6 10V4m6 16v-7m4 7H2'],
        ]];
    }

    if (in_array($role, ['manager', 'hr', 'admin'], true)) {
        $nav[] = ['label' => 'Approvals', 'items' => [
            ['label' => 'Pending approvals', 'route' => 'approvals.index', 'icon' => 'M9 12l2 2 4-4m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ]];
    }

    if ($role === 'admin') {
        $nav[] = ['label' => 'Administration', 'items' => [
            ['label' => 'Users', 'route' => 'admin.users.index', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-8 8a8 8 0 0 1 16 0'],
            ['label' => 'Settings', 'route' => 'admin.settings', 'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8-3a8 8 0 0 0-.15-1.6l2-1.55-2-3.46-2.36.95a8 8 0 0 0-1.38-.8L15.7 3h-4l-.41 2.54a8 8 0 0 0-1.38.8l-2.36-.95-2 3.46 2 1.55A8 8 0 0 0 7.4 12c0 .54.05 1.08.15 1.6l-2 1.55 2 3.46 2.36-.95c.43.35.9.6 1.38.8L11.7 21h4l.41-2.54c.48-.2.95-.45 1.38-.8l2.36.95 2-3.46-2-1.55c.1-.52.15-1.06.15-1.6Z'],
        ]];
    }
@endphp

@foreach ($nav as $group)
    <div class="mb-5">
        <div class="mb-1.5 px-3 text-[10px] font-semibold uppercase tracking-wider text-slate-muted">{{ $group['label'] }}</div>
        @foreach ($group['items'] as $item)
            @continue(! \Illuminate\Support\Facades\Route::has($item['route']))
            @php $active = request()->routeIs($item['route']) || ($item['route'] === 'leave.index' && request()->routeIs('leave.*')); @endphp
            <a href="{{ route($item['route']) }}"
               @class([
                   'relative flex h-9 items-center gap-2.5 rounded-[5px] px-3 text-[13px] transition-colors',
                   'bg-white/10 font-medium text-white' => $active,
                   'text-slate-muted hover:bg-white/5 hover:text-white' => !$active,
               ])>
                @if($active)<span class="absolute left-0 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-r bg-primary"></span>@endif
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" /></svg>
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>
@endforeach
