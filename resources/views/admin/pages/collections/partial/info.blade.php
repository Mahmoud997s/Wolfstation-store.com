@if ($collections->count() > 0)
    <span class="d-none">عرض <strong>{{ $collections->firstItem() }}</strong> إلى <strong>{{ $collections->lastItem() }}</strong> من أصل
    <strong>{{ $collections->total() }}</strong> مجموعة</span>
@endif
