<div class="nw-card overflow-hidden">
    @isset($header)
        <div class="nw-card-header">
            <h2 class="nw-card-title">{{ $header }}</h2>
            @isset($actions)<div class="flex items-center gap-2">{{ $actions }}</div>@endisset
        </div>
    @endisset
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'nw-table']) }}>
            @isset($columns)
                <thead>
                    <tr>
                        @foreach ($columns as $column)
                            <th @class(['text-right' => is_array($column) && ($column['align'] ?? null) === 'right'])>
                                {{ is_array($column) ? $column['label'] : $column }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endisset
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
    @isset($footer)<div class="border-t border-line px-3.5 py-2.5">{{ $footer }}</div>@endisset
</div>
