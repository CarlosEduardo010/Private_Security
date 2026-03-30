@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-end">
        <span class="isolate inline-flex -space-x-px rounded-lg border border-gray-200 bg-white shadow-sm">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-300 cursor-not-allowed">
                    <span aria-hidden="true">&lsaquo;</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-600 hover:text-indigo-600 hover:bg-gray-50 transition">
                    <span aria-hidden="true">&lsaquo;</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="inline-flex items-center px-3 py-2 text-sm text-gray-400">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex items-center px-3 py-2 text-sm font-semibold bg-indigo-600 text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-600 hover:text-indigo-600 hover:bg-gray-50 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-600 hover:text-indigo-600 hover:bg-gray-50 transition">
                    <span aria-hidden="true">&rsaquo;</span>
                </a>
            @else
                <span class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-300 cursor-not-allowed">
                    <span aria-hidden="true">&rsaquo;</span>
                </span>
            @endif
        </span>
    </nav>
@endif
