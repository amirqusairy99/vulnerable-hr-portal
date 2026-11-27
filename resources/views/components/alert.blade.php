<div {{ $attributes->merge(['class' => 'rounded-control border px-3 py-2.5 text-sm '.$classes()]) }} role="status">
    {{ $slot }}
</div>
