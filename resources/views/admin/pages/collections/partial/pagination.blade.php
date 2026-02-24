@if ($collections->count() > 0)
    <div class="px-data-footer border-0 bg-transparent py-0">
        <ul class="pagination justify-content-center mb-0" id="pagination-links">
            @if ($collections->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link pagination-link" href="#"
                        data-page="{{ $collections->currentPage() - 1 }}">&laquo;</a>
                </li>
            @endif

            @php
                $current = $collections->currentPage();
                $last = $collections->lastPage();
                $start = max($current - 2, 1);
                $end = min($current + 2, $last);
            @endphp

            @if ($start > 1)
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="1">1</a>
                </li>
                @if ($start > 2)
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                @endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $current)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link pagination-link" href="#"
                            data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endif
            @endfor

            @if ($end < $last)
                @if ($end < $last - 1)
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                @endif
                <li class="page-item">
                    <a class="page-link pagination-link" href="#"
                        data-page="{{ $last }}">{{ $last }}</a>
                </li>
            @endif

            @if ($collections->hasMorePages())
                <li class="page-item">
                    <a class="page-link pagination-link" href="#"
                        data-page="{{ $collections->currentPage() + 1 }}">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">&raquo;</span>
                </li>
            @endif
        </ul>
    </div>
    <div class="px-data-info d-flex justify-content-center mt-2 d-none">
        عرض <strong id="tableShowingFrom">{{ $collections->firstItem() ?? 0 }}</strong> - <strong id="tableShowingTo">{{ $collections->lastItem() ?? 0 }}</strong> من <strong id="tableTotalEntries">{{ $collections->total() }}</strong> تشكيلة
    </div>
@endif
