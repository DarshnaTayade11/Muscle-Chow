@if ($paginator->hasPages())
    <ul class="wg-pagination tf-pagination-list">
        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())
            <li class="disabled">
                <a href="#" class="pagination-link"><span class="icon icon-arrow-left"></span></a>
            </li>
        @else
            <li>
                <a href="#" data-page="{{ $paginator->currentPage() - 1 }}" class="pagination-link animate-hover-btn">
                    <span class="icon icon-arrow-left"></span>
                </a>
            </li>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="disabled"><a href="#" class="pagination-link">{{ $element }}</a></li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="active"><a href="#" class="pagination-link" data-page="{{ $page }}">{{ $page }}</a></li>
                    @else
                        <li><a href="#" class="pagination-link animate-hover-btn" data-page="{{ $page }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page --}}
        @if ($paginator->hasMorePages())
            <li>
                <a href="#" data-page="{{ $paginator->currentPage() + 1 }}" class="pagination-link animate-hover-btn">
                    <span class="icon icon-arrow-right"></span>
                </a>
            </li>
        @else
            <li class="disabled">
                <a href="#" class="pagination-link"><span class="icon icon-arrow-right"></span></a>
            </li>
        @endif
    </ul>
@endif
