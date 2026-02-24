@if ($collections->count() > 0)
    @foreach ($collections as $collection)
        <tr data-id="{{ $collection->collection_id }}">
            <td>
                <input class="form-check-input table-checkbox" type="checkbox" value="{{ $collection->collection_id }}">
            </td>
            <td>{{ $collection->collection_id }}</td>
            <td class="text-center">{{ $collection->name }}</td>
            <td class="text-center">
                {{-- تصحيح اسم المسار (route) ليعمل بشكل صحيح حسب المعرف الموجود في web.php --}}
                <a href="{{ route('collectioncons.select_item', $collection->collection_id) }}"
                    class="btn btn-outline-success btn-sm">
                    <i class="fas fa-box me-1"></i> عرض المنتجات
                </a>
            </td>
            <td class="text-center">
                {{-- تصحيح نص عربي مشوه (mojibake) داخل الملف بدون تغيير أي منطق --}}
                @if ($collection->is_active)
                    <span class="badge bg-success status-badge" style="cursor: pointer;"
                        data-id="{{ $collection->collection_id }}" data-status="1">نشط</span>
                @else
                    <span class="badge bg-secondary status-badge" style="cursor: pointer;"
                        data-id="{{ $collection->collection_id }}" data-status="0">غير نشط</span>
                @endif
            </td>
            <td>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('admin.collections.edit', $collection->collection_id) }}"
                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                        style="width: 34px; height: 34px; padding: 0;" title="تعديل">
                        <i class="fas fa-edit m-0"></i>
                    </a>
                    <button
                        class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                        data-id="{{ $collection->collection_id }}" data-name="{{ $collection->name }}"
                        style="width: 34px; height: 34px; padding: 0;" title="حذف">
                        <i class="fas fa-trash m-0"></i>
                    </button>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr class="no-results">
        <td colspan="6" class="text-center py-4">
            {{-- تصحيح نص عربي مشوه (mojibake) داخل الملف بدون تغيير أي منطق --}}
            <div class="empty-state">
                <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                <p class="mb-0">لا توجد مجموعات متاحة</p>
            </div>
        </td>
    </tr>
@endif

