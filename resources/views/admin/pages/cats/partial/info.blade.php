@if ($cats->count() > 0)
    <span class="d-none">عرض <strong>{{ $cats->firstItem() }}</strong> إلى <strong>{{ $cats->lastItem() }}</strong> من أصل
    <strong>{{ $cats->total() }}</strong> قسم</span>
@endif
