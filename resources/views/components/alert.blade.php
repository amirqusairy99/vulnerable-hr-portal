<div {{ $attributes->merge(['class' => 'flex items-start gap-2 rounded-control border px-3 py-2 text-[13px] '.$classes()]) }} role="status">
    <svg xmlns="http://www.w3.org/2000/svg" class="mt-px h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z" /></svg>
    <span>{{ $slot }}</span>
</div>
