@if($paginator->hasPages())
    <div class="flex items-center justify-between border-t border-line px-4 py-3 text-xs text-muted">
        <span>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
        <div class="flex items-center gap-1">
            @if($paginator->onFirstPage())
                <span class="nw-btn-secondary px-2 py-1 opacity-40">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="nw-btn-secondary px-2 py-1">Previous</a>
            @endif
            @foreach($paginator->links()->elements as $element)
                @if(is_string($element))
                    <span class="px-2">{{ $element }}</span>
                @elseif(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page == $paginator->currentPage())
                            <span class="rounded-control bg-primary px-2 py-1 text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-control px-2 py-1 hover:bg-neutral-soft">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="nw-btn-secondary px-2 py-1">Next</a>
            @else
                <span class="nw-btn-secondary px-2 py-1 opacity-40">Next</span>
            @endif
        </div>
    </div>
@endif
