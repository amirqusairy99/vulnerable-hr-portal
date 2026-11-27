<div {{ $attributes->merge(['class' => 'nw-card']) }}>
    @isset($header)
        <div class="flex items-center justify-between border-b border-line px-4 py-3">
            <div class="font-semibold text-ink">{{ $header }}</div>
            @isset($actions)<div>{{ $actions }}</div>@endisset
        </div>
    @endisset
    <div class="p-4">
        {{ $slot }}
    </div>
</div>
