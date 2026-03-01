@if ($prices->count() > 0)
    <div class="salla-table-wrap" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table id="dataTable" class="salla-table text-center"
            data-select-all="tableSelectAll" data-bulk-delete-btn="tableBulkDelete"
            data-selected-count="tableSelectedCount">
            <thead>
                <tr>
                    <th class="col-id"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                    <th class="sortable text-center" style="width: 60px;">#</th>
                    <th class="sortable text-center">العملة</th>
                    <th class="sortable text-center">السعر</th>
                    <th class="sortable text-center col-status">الحالة</th>
                    <th class="text-center col-actions">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prices as $price)
                    <tr data-id="{{ $price->price_id }}">
                        <td>
                            <input class="px-checkbox table-checkbox" type="checkbox"
                                value="{{ $price->price_id }}">
                        </td>
                        <td><span class="text-white-50 small">#{{ $loop->iteration + ($prices->currentPage() - 1) * $prices->perPage() }}</span></td>
                        <td class="text-center">
                            @if ($price->currency)
                                <span class="text-white fw-medium">{{ $price->currency->name }} ({{ $price->currency->logo }})</span>
                            @else
                                <span class="text-danger small">بدون عملة</span>
                            @endif
                        </td>
                        <td class="text-center"><span class="text-gold fw-bold">{{ number_format($price->cost, 2) }}</span></td>
                        <td class="text-center" style="vertical-align: middle;">
                            <label class="salla-switch" title="حالة السعر">
                                <input class="status-toggle" type="checkbox" 
                                    data-id="{{ $price->price_id }}" 
                                    data-model="price"
                                    {{ $price->is_active ? 'checked' : '' }}>
                                <span class="salla-slider"></span>
                            </label>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                <button class="px-btn-icon px-btn-icon--delete table-delete-btn" 
                                    data-id="{{ $price->price_id }}" 
                                    data-name="{{ $price->currency->name ?? 'غير محدد' }}" title="حذف">
                                    <i class="fas fa-trash-alt m-0"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="text-center py-5">
        <div class="empty-state">
            <i class="fas fa-tags fa-3x text-gold opacity-25 mb-3"></i>
            <p class="text-white-50">لا توجد أسعار متاحة لهذا المنتج</p>
        </div>
    </div>
@endif
