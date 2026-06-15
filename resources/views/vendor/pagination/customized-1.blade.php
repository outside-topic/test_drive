@if ($paginator->hasPages())

    <div class="pagination-modern">

        @if ($paginator->onFirstPage())
            <a class="nav-btn disabled" href="{{ $paginator->previousPageUrl() }}">
                ‹
            </a>
        @else
            <a class="nav-btn" href="{{ $paginator->previousPageUrl() }}">
                ‹
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <a class="page-number active">{{ $element }}</a>
            @endif

            @foreach ($element as $page => $url )
                @if ($page == $paginator->currentPage()) 
                    <a class="page-number active disabled" href="{{ $url }}">{{ $page }}</a>
                @else
                    <a class="page-number" href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endforeach

        @if ($paginator->onLastPage())
            <a href="{{ $paginator->nextPageUrl() }}" class="nav-btn disabled">
                ›
            </a>
        @else
            <a href="{{ $paginator->nextPageUrl() }}" class="nav-btn">
                ›
            </a>
        @endif

    </div>
    
@endif
