@php
    $role = auth()->user()->role;
    $paths = [
        ['leave.index', 'leave.*'],
        ['claims.index', 'claims.*'],
        ['payslips.index', 'payslips.*'],
        ['directory.index', 'directory.*'],
        ['reports.index', 'reports.*'],
        ['approvals.index', 'approvals.*'],
        ['admin.users.index', 'admin.*'],
    ];
    $current = collect($paths)->first(fn (array $p) => request()->routeIs($p[0]) || request()->routeIs($p[1]));
@endphp
<span class="text-ink">Northwind HR</span>@if($current) <span class="text-line">/</span> {{ ucfirst(str_replace('.', ' ', $current[0])) }}@endif
