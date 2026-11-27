<x-layouts.app :title="'New expense claim'" :breadcrumbs="['My workspace', 'Expense claims', 'New claim']">
    <x-card>
        <form method="POST" action="{{ route('claims.store') }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-input label="Claim title" name="title" :value="old('title')" required />
                <div>
                    <label for="category" class="nw-label">Category <span class="text-danger">*</span></label>
                    <select id="category" name="category" class="nw-input @error('category') nw-input-error @enderror" required>
                        @foreach($categories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach
                    </select>
                    @error('category')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <x-input label="Amount (RM)" name="amount" type="number" step="0.01" :value="old('amount')" required />
                <x-input label="Expense date" name="expense_date" type="date" :value="old('expense_date')" required />
            </div>
            <div>
                <label for="description" class="nw-label">Description</label>
                <textarea id="description" name="description" rows="4" class="nw-input @error('description') nw-input-error @enderror">{{ old('description') }}</textarea>
                @error('description')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="max-w-sm">
                <x-input label="Receipt" name="receipt" type="file" :help="'PDF, JPG or PNG. Max 2 MB.'" />
            </div>
            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <a href="{{ route('claims.index') }}" class="nw-btn-secondary">Cancel</a>
                <x-button type="submit" variant="primary">Submit claim</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
