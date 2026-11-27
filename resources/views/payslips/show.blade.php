<x-layouts.app :title="'Payslip — '.$payslip->period" :breadcrumbs="['My workspace', 'Payslips', $payslip->period]">
    <x-card>
        <div class="mb-6 flex items-start justify-between border-b border-line pb-5">
            <div>
                <p class="text-xs uppercase tracking-wide text-muted">Northwind Holdings Sdn Bhd</p>
                <h2 class="mt-1 text-lg font-semibold">Payslip</h2>
                <p class="mt-1 text-sm text-muted">Period {{ $payslip->period }}</p>
            </div>
            <div class="text-right text-sm">
                <p class="font-medium">{{ $payslip->user->name }}</p>
                <p class="text-muted">{{ $payslip->user->department }} · {{ $payslip->user->position }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted">Earnings</h3>
                <div class="flex justify-between border-b border-line py-2 text-sm"><span>Basic salary</span><span class="font-medium">RM {{ number_format($payslip->gross, 2) }}</span></div>
                <div class="flex justify-between border-b border-line py-2 text-sm font-semibold"><span>Gross pay</span><span>RM {{ number_format($payslip->gross, 2) }}</span></div>
            </div>
            <div>
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted">Deductions</h3>
                <div class="flex justify-between border-b border-line py-2 text-sm"><span>EPF, SOCSO &amp; tax</span><span class="font-medium">RM {{ number_format($payslip->deductions, 2) }}</span></div>
                <div class="flex justify-between border-b border-line py-2 text-sm font-semibold"><span>Total deductions</span><span>RM {{ number_format($payslip->deductions, 2) }}</span></div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between rounded-control bg-primary-soft px-4 py-3">
            <span class="font-semibold text-ink">Net pay</span>
            <span class="text-lg font-semibold text-primary">RM {{ number_format($payslip->net, 2) }}</span>
        </div>
        <p class="mt-4 text-xs text-muted">Issued {{ $payslip->issued_at->format('d/m/Y') }}</p>
    </x-card>
</x-layouts.app>
