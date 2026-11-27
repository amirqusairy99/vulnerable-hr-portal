<div x-data="{ open: false }" @keydown.escape.window="open = false" {{ $attributes }}>
    @isset($trigger)<div @click="open = true">{{ $trigger }}</div>@endisset
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-navy/50 px-4 py-16" @click.self="open = false" style="display:none">
        <div class="w-full {{ $widthClass() }} rounded-control border border-line bg-surface shadow-xl">
            <div class="flex items-center justify-between border-b border-line px-4 py-2.5">
                <h2 class="nw-card-title">{{ $title }}</h2>
                <button type="button" @click="open = false" class="flex h-7 w-7 items-center justify-center rounded text-muted hover:bg-neutral-soft hover:text-ink" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>
            <div class="p-4">{{ $slot }}</div>
            @isset($footer)<div class="flex justify-end gap-2 border-t border-line px-4 py-2.5">{{ $footer }}</div>@endisset
        </div>
    </div>
</div>
