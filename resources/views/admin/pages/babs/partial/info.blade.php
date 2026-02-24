@if ($babs->count() > 0)
    <div class="px-data-info d-none">
        عرض <strong>{{ $babs->firstItem() }}</strong> إلى <strong>{{ $babs->lastItem() }}</strong> من أصل
        <strong>{{ $babs->total() }}</strong> قسم فرعي
    </div>
@endif
