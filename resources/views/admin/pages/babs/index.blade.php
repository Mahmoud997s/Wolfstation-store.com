@extends('layouts.admin')
@section('title')
    إدارة الأقسام الفرعية
@endsection

@section('head')
    <!-- سبب التعديل: إضافة ?v=time() لمنع المتصفح من عمل Cache للملف القديم وبالتالي تظهر التعديلات -->
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}?v={{ time() }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center text-white">
            <i class="fas fa-layer-group me-3 text-gold"></i>
            <span>إدارة الأقسام الفرعية</span>
            <span class="badge bg-gold text-dark ms-3 fs-tiny rounded-pill px-2">{{ $babs->total() }} قسم فرعي</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.babs.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة قسم فرعي جديد
            </a>
        </div>
    </div>

    <div class="salla-card p-0">
        @if (session('success'))
            <div class="alert alert-success bg-dark border-success text-success mx-4 mt-4" role="alert" dir="rtl">
                <div class="d-flex align-items-center justify-content-between w-100">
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
                        <th class="col-id"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 60px;">#</th>
                        <th class="text-center">القسم الرئيسي</th>
                        <th class="text-center">اسم القسم الفرعي</th>
                        <th class="text-center" style="width: 100px;">المنتجات</th>
                        <th class="text-center" style="width: 100px;">العروض</th>
                        <th class="text-center col-status">الحالة</th>
                        <th class="text-center col-actions">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @include('admin.pages.babs.partial.table')
                </tbody>
            </table>
        </div>

        <div class="px-4 pb-4">
            @if ($babs->count() > 0)
                <div class="pagination-container-center" id="pagination-container">
                    <div class="px-data-footer border-0 bg-transparent py-0">
                        {{ $babs->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/babs/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/babs/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/admin_status.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/babs/pagination.js') }}?v={{ time() }}"></script>
@endsection
