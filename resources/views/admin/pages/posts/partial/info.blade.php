@if ($posts->count() > 0)
    <span class="d-none">عرض <strong>{{ $posts->firstItem() }}</strong> إلى <strong>{{ $posts->lastItem() }}</strong> من أصل
    <strong>{{ $posts->total() }}</strong> منتج</span>
@endif
