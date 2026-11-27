<div class="flex flex-col items-center justify-center px-4 py-12 text-center">
    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full border border-line bg-neutral-soft text-muted">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13H4m0 0V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v7m-16 0v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5" />
        </svg>
    </div>
    <p class="font-medium text-ink">{{ $title }}</p>
    @if($description)<p class="mt-1 max-w-sm text-sm text-muted">{{ $description }}</p>@endif
    @isset($action)<div class="mt-4">{{ $action }}</div>@endisset
</div>
