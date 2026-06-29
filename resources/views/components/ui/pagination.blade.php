@if ($paginator->hasPages())
    <nav class="ui-pagination" role="navigation" aria-label="Paginação">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="ui-pagination-item ui-pagination-item-disabled" aria-disabled="true">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ui-pagination-item" rel="prev">Anterior</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="ui-pagination-item ui-pagination-item-disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="ui-pagination-item ui-pagination-item-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="ui-pagination-item">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ui-pagination-item" rel="next">Próxima</a>
        @else
            <span class="ui-pagination-item ui-pagination-item-disabled" aria-disabled="true">Próxima</span>
        @endif
    </nav>
@endif
