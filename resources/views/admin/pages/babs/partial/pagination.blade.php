@if ($babs->count() > 0)
    <div class="px-data-footer border-0 bg-transparent py-0">
        <nav aria-label="Page navigation" class="px-pagination-nav">
            <ul class="pagination justify-content-center mb-0" id="pagination-links">
                @if ($babs->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link pagination-link" href="#"
                            data-page="{{ $babs->currentPage() - 1 }}"><i class="fas fa-chevron-right"></i></a>
                    </li>
                @endif

                @php
                    $current = $babs->currentPage();
                    $last = $babs->lastPage();
                    $start = max($current - 2, 1);
                    $end = min($current + 2, $last);
                @endphp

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

                @if ($babs->hasMorePages())
                    <li class="page-item">
                        <a class="page-link pagination-link" href="#"
                            data-page="{{ $babs->currentPage() + 1 }}"><i class="fas fa-chevron-left"></i></a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
    <div class="px-data-info d-flex justify-content-center mt-2 d-none">
        عرض <strong id="tableShowingFrom">{{ $babs->firstItem() ?? 0 }}</strong> - <strong id="tableShowingTo">{{ $babs->lastItem() ?? 0 }}</strong> من <strong id="tableTotalEntries">{{ $babs->total() }}</strong> قسم فرعي
    </div>
@endif
