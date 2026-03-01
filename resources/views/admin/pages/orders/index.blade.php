@extends('layouts.admin')

@section('title', '')

@section('head')
    <!-- سبب التعديل: إضافة ?v=time() لمنع المتصفح من عمل Cache للملف القديم وبالتالي تظهر التعديلات -->
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}?v={{ time() }}">
@endsection

@section('app')
    <meta name="post-id" content="orders-index">
    
    <section class="admin-page p-0">
        {{-- Page Header: Title and Actions in ONE row --}}
        <header class="d-flex justify-content-between align-items-center mb-5 px-4 pt-4">
            <div class="admin-page__path mb-0">
                <i class="fas fa-shopping-bag text-gold"></i>
                <h1 class="admin-page__title mb-0" style="font-size: 1.4rem;">إدارة الطلبات</h1>
            </div>
            <div class="admin-page__actions">
                <button id="tableBulkDelete" class="btn-salla-danger d-flex align-items-center gap-2" style="border-radius: 10px; height: 42px; padding: 0 20px;" disabled>
                    <i class="fas fa-trash-alt"></i> 
                    <span>حذف المحدد (<span id="tableSelectedCount">0</span>)</span>
                </button>
            </div>
        </header>

        {{-- Alerts Section --}}
        @if (session('success') || session('error'))
            <div class="px-4 mb-4">
                @if (session('success'))
                    <div class="alert alert-success bg-dark border-success text-success mb-0 rounded-3" role="alert" dir="rtl">
                        <div class="d-flex align-items-center justify-content-between">
                            <div><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger bg-dark border-danger text-danger mb-0 rounded-3" role="alert" dir="rtl">
                        <div class="d-flex align-items-center justify-content-between">
                            <div><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Row 1: Search & Filters (Independent Floating Elements) --}}
        <div class="px-4 mb-5">
            <div class="d-flex align-items-center mb-4 px-3 py-2 rounded-3" style="background: rgba(170, 131, 24, 0.08); border: 1px solid rgba(212, 175, 55, 0.15); width: fit-content; backdrop-filter: blur(5px);">
                <i class="fas fa-search text-gold" style="margin-left: 12px;"></i>
                <span style="font-weight: 500; font-size: 0.95rem; color: #fff;">بحث وفلترة</span>
            </div>
            <div class="d-flex justify-content-between align-items-center gap-3">
                @include('admin.shared.searchBar')
            </div>
        </div>

        {{-- Row 2: Table (Floating Independently) --}}
        <div class="px-4 mb-3">
            <div class="d-flex align-items-center mb-4 px-3 py-2 rounded-3" style="background: rgba(170, 131, 24, 0.08); border: 1px solid rgba(212, 175, 55, 0.15); width: fit-content; backdrop-filter: blur(5px);">
                <i class="fas fa-list-ul text-gold" style="margin-left: 12px;"></i>
                <span style="font-weight: 500; font-size: 0.95rem; color: #fff;">قائمة الطلبات</span>
            </div>
            
            <div class="salla-table-wrap mt-0 overflow-hidden" style="background: rgba(15, 15, 15, 0.4); backdrop-filter: blur(15px); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 15px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
                <table id="dataTable" class="salla-table text-center mb-0"
                    data-select-all="tableSelectAll" data-bulk-delete-btn="tableBulkDelete"
                    data-selected-count="tableSelectedCount">
                    <thead>
                        <tr style="background: rgba(170, 131, 24, 0.05);">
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
                    <tbody style="background: transparent;">
                        @include('admin.pages.orders.partial.table')
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Row 3: Pagination (Floating Independently) - Centered Aligned --}}
        <div class="px-4 mb-5">
            <div class="d-flex justify-content-center align-items-center position-relative mt-5">
                <div class="pagination-container-center m-0" id="pagination-container">
                    @include('admin.pages.orders.partial.pagination')
                </div>
                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background: rgba(170, 131, 24, 0.05); border: 1px solid rgba(212, 175, 55, 0.1); color: var(--salla-text-muted); font-size: 0.85rem; position: absolute; left: 0;">
                    <i class="fas fa-list-ol text-gold" style="margin-left: 8px;"></i>
                    <span>عرضت كل صفحة</span>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/orders/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/orders/delete_multiple.js') }}?v={{ time() }}"></script>
@endsection
