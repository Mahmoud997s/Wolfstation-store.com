@if ($babs->count() > 0)
    @foreach ($babs as $bab)
        <tr data-id="{{ $bab->bab_id }}">
            <td>
                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $bab->bab_id }}">
            </td>
            <td class="text-center"><span class="text-white-50 small">#{{ $bab->bab_id }}</span></td>
            <td class="text-center">
                @php
                    $cat = \App\Models\Cat::where('cat_id', $bab->cat_id)->first();
                @endphp
                <span class="text-gold fw-medium">{{ $cat->name ?? 'غير محدد' }}</span>
            </td>
            <td class="text-center fw-medium text-white">{{ $bab->name }}</td>
            <td class="text-center">
                <a href="{{ route('posts.filter', $bab->bab_id) }}" class="btn-salla-sm text-decoration-none px-3" title="المنتجات">
                    <i class="fas fa-box text-gold"></i>
                </a>
            </td>
            <td class="text-center">
                <a href="{{ route('offars.filter', $bab->bab_id) }}" class="btn-salla-sm text-decoration-none px-3" title="العروض">
                    <i class="fas fa-percent text-gold"></i>
                </a>
            </td>
            <td class="text-center">
                <label class="salla-switch" title="حالة القسم الفرعي">
                    <input class="status-toggle" type="checkbox" 
                        data-id="{{ $bab->bab_id }}" 
                        data-model="bab" 
                        data-column="is_active"
                        {{ $bab->is_active ? 'checked' : '' }}>
                    <span class="salla-slider"></span>
                </label>
            </td>
            <td>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.babs.edit', $bab->bab_id) }}"
                       class="px-btn-icon px-btn-icon--edit" title="تعديل">
                        <i class="fas fa-edit m-0"></i>
                    </a>
                    <button class="px-btn-icon px-btn-icon--delete table-delete-btn"
                            data-id="{{ $bab->bab_id }}" data-name="{{ $bab->name }}" title="حذف">
                        <i class="fas fa-trash-alt m-0"></i>
                    </button>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="8" class="text-center py-5">
            <div class="py-4">
                <i class="fas fa-layer-group fa-3x text-gold opacity-25 mb-3"></i>
                <h5 class="text-white-50">لا توجد أقسام فرعية متاحة</h5>
                <p class="text-muted small">ابدأ بإضافة أول قسم فرعي للمتجر</p>
            </div>
        </td>
    </tr>
@endif

