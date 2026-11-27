<div {{ $attributes->merge(['class' => 'nw-card']) }}>
    @isset($header)
        <div class="nw-card-header">
            <h2 class="nw-card-title">{{ $header }}</h2>
            @isset($actions)<div class="flex items-center gap-2">{{ $actions }}</div>@endisset
        </div>
    @endisset
    <div class="nw-card-body">
        {{ $slot }}
    </div>
</div>
