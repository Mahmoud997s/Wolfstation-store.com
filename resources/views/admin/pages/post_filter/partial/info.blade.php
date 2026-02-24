@if ($prices->count() > 0)
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div id="info-container" class="text-muted d-none">
            عرض <strong>{{ $prices->firstItem() }}</strong> إلى
            <strong>{{ $prices->lastItem() }}</strong> من
            أصل
            <strong>{{ $prices->total() }}</strong> سعر
            للمنتج: <strong>{{ $post->title }}</strong>
        </div>
        <div class="dropdown me-auto">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false" id="perPageToggle">
                {{ $prices->perPage() }} لكل صفحة
            </button>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item per-page-item" href="#" data-per-page="10">10 لكل صفحة</a>
                </li>
                <li>
                    <a class="dropdown-item per-page-item" href="#" data-per-page="25">25 لكل صفحة</a>
                </li>
                <li>
                    <a class="dropdown-item per-page-item" href="#" data-per-page="50">50 لكل صفحة</a>
                </li>
                <li>
                    <a class="dropdown-item per-page-item" href="#" data-per-page="100">100 لكل صفحة</a>
                </li>
            </ul>
        </div>
    </div>
@endif
