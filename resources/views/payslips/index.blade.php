<x-layouts.app :title="'Payslips'" :breadcrumbs="['My workspace', 'Payslips']">
    <x-card>
        @if($payslips->isEmpty())
            <x-empty-state title="No payslips" description="Payslips will appear here once issued." />
        @else
            <div class="overflow-x-auto">
                <table class="nw-table">
                    <thead><tr><th>Period</th><th>Employee</th><th class="text-right">Gross</th><th class="text-right">Deductions</th><th class="text-right">Net pay</th><th>Issued</th></tr></thead>
                    <tbody>
                        @foreach($payslips as $payslip)
                            <tr>
                                <td><a href="{{ route('payslips.show', $payslip) }}" class="nw-link font-medium">{{ $payslip->period }}</a></td>
                                <td>{{ $payslip->user->name }}</td>
                                <td class="text-right">RM {{ number_format($payslip->gross, 2) }}</td>
                                <td class="text-right text-muted">RM {{ number_format($payslip->deductions, 2) }}</td>
                                <td class="text-right font-medium">RM {{ number_format($payslip->net, 2) }}</td>
                                <td class="text-muted">{{ $payslip->issued_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$payslips" />
        @endif
    </x-card>
</x-layouts.app>
