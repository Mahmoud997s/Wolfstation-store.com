@if ($orders->count() > 0)
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 w-100">
        <div class="px-data-info d-flex align-items-center gap-3">
            <span id="info-container" class="d-none">
                @include('admin.pages.orders.partial.info')
            </span>
            <div class="dropdown me-auto">
                <button class="btn btn-sm border-gold text-gold bg-transparent dropdown-toggle px-3" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false" id="perPageToggle" style="height: 34px; border-radius: 8px;">
                    <i class="fas fa-list-ol ms-2"></i>
                    <span>{{ $orders->perPage() }} لكل صفحة</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark border-gold shadow-lg text-end">
                    <li><a class="dropdown-item per-page-item" href="#" data-per-page="10">10 لكل صفحة</a></li>
                    <li><a class="dropdown-item per-page-item" href="#" data-per-page="25">25 لكل صفحة</a></li>
                    <li><a class="dropdown-item per-page-item" href="#" data-per-page="50">50 لكل صفحة</a></li>
                    <li><a class="dropdown-item per-page-item" href="#" data-per-page="100">100 لكل صفحة</a></li>
                </ul>
            </div>
        </div>

        <div class="px-data-footer border-0 bg-transparent py-0 m-0">
            <nav aria-label="Page navigation" class="px-pagination-nav">
                <ul class="pagination justify-content-center mb-0" id="pagination-links">
                    @if ($orders->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link pagination-link" href="#"
                                data-page="{{ $orders->currentPage() - 1 }}"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    @endif

                    @php
                        $current = $orders->currentPage();
                        $last = $orders->lastPage();
                        $start = max($current - 2, 1);
                        $end = min($current + 2, $last);
                    @endphp

                    @for ($page = $start; $page <= $end; $page++)
                        @if ($page == $current)
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link pagination-link" href="#"
                                    data-page="{{ $page }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endfor

                    @if ($orders->hasMorePages())
                        <li class="page-item">
                            <a class="page-link pagination-link" href="#"
                                data-page="{{ $orders->currentPage() + 1 }}"><i class="fas fa-chevron-left"></i></a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
@endif
