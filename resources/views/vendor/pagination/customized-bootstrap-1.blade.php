@if ($paginator->hasPages())


    
    <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center border-top w-100 px-3">
        <span class="text-muted small">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} entries</span>
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0">
                @if ($paginator->onFirstPage())                   
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}">Previous</a></li>
                @endif

                @foreach ($elements as $element)

                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())                              
                                <li class="page-item active" aria-current="page"><a class="page-link">{{ $page }}</a></li>
                            @else
                                <li class="page-item" aria-current="page"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif 
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->onLastPage())
                    <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}">Next</a></li>
                @endif
            </ul>
        </nav>
    </div>

@endif
