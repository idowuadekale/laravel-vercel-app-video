@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mt-14 flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="grid h-11 w-11 place-items-center rounded-full border border-brand-900/10 text-brand-950/30" aria-hidden="true"><x-icon name="arrow-left" class="h-4 w-4" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-11 w-11 place-items-center rounded-full border border-brand-900/15 bg-white transition hover:bg-brand-900 hover:text-white" aria-label="Previous page"><x-icon name="arrow-left" class="h-4 w-4" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-brand-950/40">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="grid h-11 min-w-[2.75rem] place-items-center rounded-full bg-brand-900 px-3 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="grid h-11 min-w-[2.75rem] place-items-center rounded-full border border-brand-900/15 bg-white px-3 text-sm font-medium transition hover:bg-brand-900 hover:text-white" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-11 w-11 place-items-center rounded-full border border-brand-900/15 bg-white transition hover:bg-brand-900 hover:text-white" aria-label="Next page"><x-icon name="arrow-right" class="h-4 w-4" /></a>
        @else
            <span class="grid h-11 w-11 place-items-center rounded-full border border-brand-900/10 text-brand-950/30" aria-hidden="true"><x-icon name="arrow-right" class="h-4 w-4" /></span>
        @endif
    </nav>
@endif
