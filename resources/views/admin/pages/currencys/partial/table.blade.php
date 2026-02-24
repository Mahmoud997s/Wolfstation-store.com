@if ($currencys->count() > 0)
    @foreach ($currencys as $currency)
        <tr data-id="{{ $currency->currencie_id }}">
            <td>
                <input class="form-check-input table-checkbox" type="checkbox" value="{{ $currency->currencie_id }}">
            </td>
            <td>{{ $currency->currencie_id }}</td>
            <td class="text-center">{{ $currency->name }}</td>
            <td class="text-center">{{ number_format($currency->cost, 2) }}</td>
            <td class="text-center">{{ $currency->logo }}</td>
            <td class="text-center">
                @if ($currency->is_active)
                    <span class="badge bg-success status-badge" style="cursor: pointer;"
                        data-id="{{ $currency->currencie_id }}" data-status="1">نشط</span>
                @else
                    <span class="badge bg-secondary status-badge" style="cursor: pointer;"
                        data-id="{{ $currency->currencie_id }}" data-status="0">غير نشط</span>
                @endif
            </td>
            <td>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('admin.currencys.edit', $currency->currencie_id) }}"
                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                        style="width: 34px; height: 34px; padding: 0;" title="تعديل">
                        <i class="fas fa-edit m-0"></i>
                    </a>
                    <button
                        class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                        data-id="{{ $currency->currencie_id }}" data-name="{{ $currency->name }}"
                        style="width: 34px; height: 34px; padding: 0;" title="حذف">
                        <i class="fas fa-trash m-0"></i>
                    </button>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr class="no-results">
        <td colspan="7" class="text-center py-4">
            <div class="empty-state">
                <i class="fas fa-money-bill fa-3x text-muted mb-3"></i>
                <p class="mb-0">لا توجد عملات متاحة</p>
            </div>
        </td>
    </tr>
@endif
