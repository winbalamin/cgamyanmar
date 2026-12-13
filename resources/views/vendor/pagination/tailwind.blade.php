@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination"
         class="flex flex-wrap items-center justify-between gap-3">

        <p class="text-xs text-stone-500">
            Showing <span class="font-medium text-stone-700">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-stone-700">{{ $paginator->lastItem() }}</span>
            of <span class="font-medium text-stone-700">{{ $paginator->total() }}</span>
        </p>

        <div class="flex items-center gap-1">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="cursor-not-allowed rounded-lg border border-stone-200 px-3 py-1.5 text-xs text-stone-300">
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50">
                    Previous
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-xs text-stone-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="rounded-lg bg-stone-900 px-3 py-1.5 text-xs font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50">
                    Next
                </a>
            @else
                <span class="cursor-not-allowed rounded-lg border border-stone-200 px-3 py-1.5 text-xs text-stone-300">
                    Next
                </span>
            @endif
        </div>
    </nav>
@endif
