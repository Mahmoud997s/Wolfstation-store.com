@if ($currencys->count() > 0)
    <span class="d-none">عرض <strong>{{ $currencys->firstItem() }}</strong> إلى <strong>{{ $currencys->lastItem() }}</strong> من أصل
    <strong>{{ $currencys->total() }}</strong> عملة</span>
@endif
