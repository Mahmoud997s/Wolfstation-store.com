@extends('layouts.admin')
@section('title')
    إدارة الطلبات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-shopping-bag me-3 text-gold"></i>
            <span>إدارة الطلبات</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash-alt me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
        </div>
    </div>

    <div class="salla-card p-0">
        @if (session('success'))
            <div class="alert alert-success bg-dark border-success text-success mx-4 mt-4" role="alert" dir="rtl">
                <div class="d-flex align-items-center justify-content-between">
                    <div><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger bg-dark border-danger text-danger mx-4 mt-4" role="alert" dir="rtl">
                <div class="d-flex align-items-center justify-content-between">
                    <div><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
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
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center">#</th>
                        <th class="text-center">رقم الطلب</th>
                        <th class="text-center">اسم العميل</th>
                        <th class="text-center">الهاتف</th>
                        <th class="text-center">الإجمالي</th>
                        <th class="text-center">طريقة الدفع</th>
                        <th class="text-center">التاريخ</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @include('admin.pages.orders.partial.table')
                </tbody>
            </table>
        </div>

        <div class="px-4 pb-4">
            <div id="pagination-container">
                @include('admin.pages.orders.partial.pagination')
            </div>
        </div>
    </div>

    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    
    <script src="{{ asset('js/Admin/orders/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/orders/delete_multiple.js') }}?v={{ time() }}"></script>
@endsection
