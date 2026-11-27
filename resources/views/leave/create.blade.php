<x-layouts.app :title="'New leave request'" :breadcrumbs="['My workspace', 'Leave requests', 'New request']">
    <x-card>
        <form method="POST" action="{{ route('leave.store') }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="type" class="nw-label">Leave type <span class="text-danger">*</span></label>
                    <select id="type" name="type" class="nw-input @error('type') nw-input-error @enderror" required>
                        @foreach($types as $type)<option value="{{ $type }}" @selected(old('type') === $type)>{{ $type }}</option>@endforeach
                    </select>
                    @error('type')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <x-input label="Number of days" name="days" type="number" :value="old('days', 1)" required />
                <x-input label="Start date" name="start_date" type="date" :value="old('start_date')" required />
                <x-input label="End date" name="end_date" type="date" :value="old('end_date')" required />
            </div>
            <div>
                <label for="reason" class="nw-label">Reason <span class="text-danger">*</span></label>
                <textarea id="reason" name="reason" rows="4" class="nw-input @error('reason') nw-input-error @enderror" required>{{ old('reason') }}</textarea>
                @error('reason')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="max-w-sm">
                <x-input label="Supporting document" name="attachment" type="file" :help="'PDF, JPG or PNG. Max 2 MB.'" />
            </div>
            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <a href="{{ route('leave.index') }}" class="nw-btn-secondary">Cancel</a>
                <x-button type="submit" variant="primary">Submit request</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
