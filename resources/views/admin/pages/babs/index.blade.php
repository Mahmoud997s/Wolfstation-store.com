@extends('layouts.admin')
@section('title')
    إدارة الأقسام الفرعية
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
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

        <div class="salla-table-wrap mx-4 mb-4">
            <table id="dataTable" class="salla-table text-center"
                data-select-all="tableSelectAll" data-bulk-delete-btn="tableBulkDelete"
                data-selected-count="tableSelectedCount">
                <thead>
                    <tr>
                        <th style="width: 50px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 80px;">#</th>
                        <th class="text-center">القسم الرئيسي</th>
                        <th class="text-center">اسم القسم الفرعي</th>
                        <th class="text-center" style="width: 120px;">المنتجات</th>
                        <th class="text-center" style="width: 120px;">العروض</th>
                        <th class="text-center" style="width: 100px;">الحالة</th>
                        <th class="text-center" style="width: 150px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @include('admin.pages.babs.partial.table')
                </tbody>
            </table>
        </div>

        <div class="px-4 pb-4">
            @if ($babs->count() > 0)
                <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-2" id="pagination-container">
                    <div class="px-data-footer border-0 bg-transparent py-0">
                        {{ $babs->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                    <div class="px-data-info d-none">
                        عرض <strong id="tableShowingFrom">{{ $babs->firstItem() ?? 0 }}</strong> - <strong id="tableShowingTo">{{ $babs->lastItem() ?? 0 }}</strong> من <strong id="tableTotalEntries">{{ $babs->total() }}</strong> قسم فرعي
                    </div>
                </div>
            @endif
        </div>
    </div>

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    
    <script src="{{ asset('js/Admin/babs/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/babs/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/babs/change_active.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/babs/pagination.js') }}?v={{ time() }}"></script>
@endsection
