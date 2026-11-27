<x-layouts.app :title="'System settings'" :breadcrumbs="['Administration', 'Settings']">
    <div class="space-y-4">
        <x-card header="General">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf @method('PATCH')
                <x-input label="Company name" name="company_name" :value="old('company_name', $companyName)" required />
                <x-input label="Webhook URL" name="webhook_url" type="url" :value="old('webhook_url', $webhookUrl)" :help="'Chat notifications are sent to this address.'" />
                <x-input label="Holiday source URL" name="holiday_source_url" type="url" :value="old('holiday_source_url', $holidaySourceUrl)" />
                <div class="flex justify-end border-t border-line pt-4">
                    <x-button type="submit" variant="primary">Save settings</x-button>
                </div>
            </form>
        </x-card>

        <x-card header="Public holidays">
            <form method="POST" action="{{ route('admin.holidays.import') }}" class="mb-4 flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-[260px] flex-1">
                    <label for="source_url" class="nw-label">Import from URL</label>
                    <input id="source_url" name="source_url" type="url" class="nw-input" placeholder="https://" required>
                </div>
                <x-button type="submit">Import holidays</x-button>
            </form>
            @if($holidays->isEmpty())
                <x-empty-state title="No holidays on record" />
            @else
                <div class="overflow-x-auto">
                    <table class="nw-table">
                        <thead><tr><th>Date</th><th>Name</th><th>Source</th></tr></thead>
                        <tbody>
                            @foreach($holidays as $holiday)
                                <tr><td>{{ $holiday->date->format('d/m/Y') }}</td><td>{{ $holiday->name }}</td><td class="text-muted">{{ $holiday->source }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

        <x-card header="Notifications">
            <form method="POST" action="{{ route('admin.webhook.test') }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-[260px] flex-1">
                    <label for="test_webhook_url" class="nw-label">Test webhook URL</label>
                    <input id="test_webhook_url" name="webhook_url" type="url" class="nw-input" value="{{ $webhookUrl }}" required>
                </div>
                <x-button type="submit">Send test</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>
