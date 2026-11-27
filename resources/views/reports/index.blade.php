<x-layouts.app :title="'Reports'" :breadcrumbs="['People & reports', 'Reports']">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-card><div class="text-2xl font-semibold">{{ $totalLeave }}</div><div class="mt-1 text-[13px] text-muted">Leave requests</div></x-card>
        <x-card><div class="text-2xl font-semibold">{{ $totalClaims }}</div><div class="mt-1 text-[13px] text-muted">Expense claims</div></x-card>
        <x-card><div class="text-2xl font-semibold">{{ $pendingClaims }}</div><div class="mt-1 text-[13px] text-muted">Pending claims</div></x-card>
    </div>

    <x-card class="mt-4" header="Export data">
        <form method="GET" action="{{ route('reports.export') }}" class="flex flex-wrap items-end gap-3">
            <div class="w-48">
                <label for="type" class="nw-label">Dataset</label>
                <select id="type" name="type" class="nw-input">
                    <option value="claims">Expense claims</option>
                    <option value="leave">Leave requests</option>
                </select>
            </div>
            <div class="w-40">
                <label for="format" class="nw-label">Format</label>
                <select id="format" name="format" class="nw-input">
                    <option value="csv">CSV</option>
                    <option value="pdf">PDF</option>
                </select>
            </div>
            <div class="min-w-[180px] flex-1">
                <label for="report_name" class="nw-label">Report name</label>
                <input id="report_name" name="report_name" type="text" class="nw-input" placeholder="Optional file name">
            </div>
            <x-button type="submit" variant="primary">Export</x-button>
        </form>
    </x-card>
</x-layouts.app>
