@extends('layouts.admin')
@section('title')
    إدارة الأقسام
@endsection

@section('head')
    <!-- سبب التعديل: إضافة ?v=time() لمنع المتصفح من عمل Cache للملف القديم وبالتالي تظهر التعديلات -->
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}?v={{ time() }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-folder-open me-3 text-gold"></i>
            <span>إدارة الأقسام</span>
            <span class="badge bg-gold text-dark ms-3 fs-tiny rounded-pill px-2">{{ $cats->total() }} قسم</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash-alt me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.cats.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة قسم جديد
            </a>
        </div>
    </div>

    <div class="salla-card p-0">
        @if (session('success'))
            <div class="alert alert-success bg-dark border-success text-success mx-4 mt-4" role="alert" dir="rtl">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                        @if (session('next_step_route'))
                            <a href="{{ session('next_step_route') }}" class="btn-salla-sm px-3">
                                <i class="fas fa-arrow-left me-1"></i> الخطوة التالية
                            </a>
                        @endif
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger bg-dark border-danger text-danger mx-4 mt-4" role="alert" dir="rtl">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        <div class="px-4 pt-4 pb-2">
            @include('admin.shared.searchBar')
        </div>

        <div class="salla-table-wrap">
            <table id="dataTable" class="salla-table text-center"
                data-select-all="tableSelectAll" data-bulk-delete-btn="tableBulkDelete"
                data-selected-count="tableSelectedCount">
                <thead>
                    <tr>
                        <th style="width: 50px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 80px;">#</th>
                        <th class="text-center">اسم القسم</th>
                        <th class="text-center">الروابط السريعة</th>
                        <th class="text-center" style="width: 120px;">الحالة</th>
                        <th class="text-center" style="width: 150px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($cats->count() > 0)
                        @foreach ($cats as $cat)
                            <tr data-id="{{ $cat->cat_id }}">
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $cat->cat_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $cat->cat_id }}</span></td>
                                <td class="text-center fw-medium text-white">{{ $cat->name }}</td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                                        <a href="{{ route('babs.filter', $cat->cat_id) }}" class="btn-salla-sm" title="الأقسام الفرعية">
                                            <i class="fas fa-folder text-gold"></i>
                                        </a>
                                        <a href="{{ route('brands.filter', $cat->cat_id) }}" class="btn-salla-sm" title="البراندات">
                                            <i class="fas fa-tags text-gold"></i>
                                        </a>
                                        <a href="{{ route('posts.filter', $cat->cat_id) }}" class="btn-salla-sm" title="المنتجات">
                                            <i class="fas fa-box text-gold"></i>
                                        </a>
                                        <a href="{{ route('offars.filter', $cat->cat_id) }}" class="btn-salla-sm" title="العروض">
                                            <i class="fas fa-percent text-gold"></i>
                                        </a>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <label class="salla-switch" title="حالة القسم">
                                        <input class="status-toggle" type="checkbox" data-id="{{ $cat->cat_id }}" data-model="cat" {{ $cat->is_active ? 'checked' : '' }}>
                                        <span class="salla-slider"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- 
                                            تعليق عربي: توحيد الروابط السريعة والإجراءات في قائمة عائمة واحدة 
                                            لتحسين تجربة المستخدم ومنع تشوهات الجداول
                                        --}}
                                        <button class="px-btn-icon ws-action-btn" 
                                                type="button" 
                                                data-overlay-target="actions-cat-{{ $cat->cat_id }}"
                                                title="خيارات القسم">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>

                                        {{-- القالب المخفي للقائمة العائمة --}}
                                        <template id="actions-cat-{{ $cat->cat_id }}">
                                            <div class="ws-overlay-card-content">
                                                <div class="px-3 py-2 text-gold-light small fw-bold">الروابط السريعة</div>
                                                <a href="{{ route('babs.filter', $cat->cat_id) }}" class="ws-overlay-item">
                                                    <i class="fas fa-folder text-gold"></i>
                                                    <span>الأقسام الفرعية</span>
                                                </a>
                                                <a href="{{ route('brands.filter', $cat->cat_id) }}" class="ws-overlay-item">
                                                    <i class="fas fa-tags text-gold"></i>
                                                    <span>البراندات</span>
                                                </a>
                                                <a href="{{ route('posts.filter', $cat->cat_id) }}" class="ws-overlay-item">
                                                    <i class="fas fa-box text-gold"></i>
                                                    <span>المنتجات</span>
                                                </a>
                                                
                                                <div class="ws-overlay-divider"></div>
                                                <div class="px-3 py-2 text-gold-light small fw-bold">إدارة القسم</div>
                                                
                                                <a href="{{ route('admin.cats.edit', $cat->cat_id) }}" class="ws-overlay-item">
                                                    <i class="fas fa-edit text-warning"></i>
                                                    <span>تعديل البيانات</span>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="ws-overlay-item text-danger table-delete-btn" 
                                                        data-id="{{ $cat->cat_id }}" 
                                                        data-name="{{ $cat->name }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                    <span>حذف القسم</span>
                                                </button>
                                            </div>
                                        </template>

                                        <a href="{{ route('admin.cats.edit', $cat->cat_id) }}" 
                                           class="px-btn-icon px-btn-icon--edit" title="تعديل">
                                            <i class="fas fa-edit m-0"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-folder-open fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد أقسام متاحة</h5>
                                    <p class="text-muted small">ابدأ بإضافة أول قسم رئيسي للمتجر</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="px-4 pb-4">
            @if ($cats->count() > 0)
                <div class="pagination-container-center" id="pagination-container">
                    <div class="px-data-footer border-0 bg-transparent py-0">
                        {{ $cats->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/cats/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/cats/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/admin_status.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/cats/pagination.js') }}?v={{ time() }}"></script>
@endsection