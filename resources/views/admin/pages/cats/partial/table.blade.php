{{-- تصحيح نصوص عربي مشوهة (mojibake) لضمان ظهور الواجهة بشكل صحيح --}}
@if ($cats->count() > 0)
    @foreach ($cats as $cat)
        <tr data-id="{{ $cat->cat_id }}">
            <td>
                <input class="form-check-input table-checkbox" type="checkbox" value="{{ $cat->cat_id }}">
            </td>
            <td>{{ $cat->cat_id }}</td>
            <td class="text-center">{{ $cat->name }}</td>
            <td class="text-center">
                <a href="{{ route('cats.filter', $cat->cat_id) }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-folder me-1"></i> عرض الأقسام الفرعية
                </a>
            </td>
            <td class="text-center">
                <a href="{{ route('cats.filter', $cat->cat_id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-tags me-1"></i> عرض المركات
                </a>
            </td>
            <td class="text-center">
                <a href="{{ route('cats.filter', $cat->cat_id) }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-box me-1"></i> عرض المنتجات
                </a>
            </td>
            <td class="text-center">
                <a href="{{ route('cats.filter', $cat->cat_id) }}" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-percent me-1"></i> عرض العروض
                </a>
            </td>
            <td class="text-center">
                <a href="{{ route('blogseos.filter', $cat->cat_id) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-newspaper me-1"></i> عرض المقالات
                </a>
            </td>
            <td class="text-center">
                @if ($cat->is_active)
                    <span class="badge bg-success status-badge" style="cursor: pointer;" data-id="{{ $cat->cat_id }}"
                        data-status="1">نشط</span>
                @else
                    <span class="badge bg-secondary status-badge" style="cursor: pointer;"
                        data-id="{{ $cat->cat_id }}" data-status="0">غير نشط</span>
                @endif
            </td>
            <td>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('admin.cats.edit', $cat->cat_id) }}" 
                       class="px-btn-icon px-btn-icon--edit" title="تعديل">
                        <i class="fas fa-edit m-0"></i>
                    </a>
                    <button class="px-btn-icon px-btn-icon--delete table-delete-btn" 
                            data-id="{{ $cat->cat_id }}" data-name="{{ $cat->name }}" title="حذف">
                        <i class="fas fa-trash m-0"></i>
                    </button>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr class="no-results">
        <td colspan="10" class="text-center py-4">
            <div class="empty-state">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="mb-0">لا توجد أقسام متاحة</p>
            </div>
        </td>
    </tr>
@endif

