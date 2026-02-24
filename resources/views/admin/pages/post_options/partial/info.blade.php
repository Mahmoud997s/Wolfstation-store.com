@if ($postOptions->count() > 0)
    عرض <strong>{{ $postOptions->firstItem() }}</strong> إلى <strong>{{ $postOptions->lastItem() }}</strong> من أصل
    <strong>{{ $postOptions->total() }}</strong> خيار
@endif
