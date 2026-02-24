{{-- ============================================================
     prices/partial/info.blade.php
     JS hooks preserved: #info-container, #perPageToggle, .per-page-item
     ============================================================ --}}
@if ($prices->count() > 0)
    {{-- معلومات العرض — px-data-info مطلوب للتنسيق --}}
    <div id="info-container" class="px-data-info d-none">
        عرض <strong>{{ $prices->firstItem() }}</strong> إلى
        <strong>{{ $prices->lastItem() }}</strong> من أصل
        <strong>{{ $prices->total() }}</strong> سعر
    </div>

    {{-- قائمة اختيار عدد السجلات — #perPageToggle و .per-page-item مطلوبان من pagination.js --}}
    <div class="dropdown me-auto">
        <button class="px-per-page-btn dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                id="perPageToggle">
            <i class="fas fa-list-ol" style="font-size: 0.75rem; opacity: 0.6;"></i>
            {{ $prices->perPage() }} لكل صفحة
        </button>
        <ul class="dropdown-menu dropdown-menu-start">
            <li><a class="dropdown-item per-page-item" href="#" data-per-page="10">10 لكل صفحة</a></li>
            <li><a class="dropdown-item per-page-item" href="#" data-per-page="25">25 لكل صفحة</a></li>
            <li><a class="dropdown-item per-page-item" href="#" data-per-page="50">50 لكل صفحة</a></li>
            <li><a class="dropdown-item per-page-item" href="#" data-per-page="100">100 لكل صفحة</a></li>
        </ul>
    </div>
@endif
