<x-layouts.app :title="$profile->name" :breadcrumbs="['People', 'Employee directory', $profile->name]">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2" header="Employee details">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                @foreach([
                    'Full name' => $profile->name,
                    'Work email' => $profile->email,
                    'Department' => $profile->department ?? '—',
                    'Position' => $profile->position ?? '—',
                    'Phone' => $profile->phone ?? '—',
                    'Reports to' => $profile->manager?->name ?? '—',
                    'Hire date' => $profile->hire_date?->format('d/m/Y') ?? '—',
                    'Role' => ucfirst($profile->role),
                ] as $label => $value)
                    <div>
                        <dt class="text-muted">{{ $label }}</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-card>

        <x-card header="At a glance">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Leave requests</dt><dd class="font-medium">{{ $profile->leaveRequests()->count() }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Expense claims</dt><dd class="font-medium">{{ $profile->expenseClaims()->count() }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Payslips</dt><dd class="font-medium">{{ $profile->payslips()->count() }}</dd></div>
            </dl>
        </x-card>
    </div>
</x-layouts.app>
