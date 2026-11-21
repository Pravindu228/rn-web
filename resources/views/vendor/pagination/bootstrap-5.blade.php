@if ($paginator->hasPages())
    <nav class="custom-pagination-container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 w-100" role="navigation" aria-label="Pagination Navigation">
        
        {{-- Results Counter Pill Badge --}}
        <div class="pagination-results-badge">
            <i class="bi bi-collection-fill text-danger me-2"></i>
            <span>Showing</span>
            <span class="badge-num text-danger fw-black">{{ $paginator->firstItem() }}</span>
            <span>to</span>
            <span class="badge-num text-danger fw-black">{{ $paginator->lastItem() }}</span>
            <span>of</span>
            <span class="badge-num text-white fw-black">{{ $paginator->total() }}</span>
            <span>results</span>
        </div>

        {{-- Page Navigation Controls --}}
        <div>
            <ul class="pagination mb-0 d-flex align-items-center gap-2">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <span class="page-link" aria-hidden="true">
                            <i class="bi bi-chevron-left me-1"></i> Prev
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                            <i class="bi bi-chevron-left me-1"></i> Prev
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                            Next <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <span class="page-link" aria-hidden="true">
                            Next <i class="bi bi-chevron-right ms-1"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
