@extends('layouts.admin')
@section('title')
    إدارة المجموعات (Collections)
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-layer-group me-3 text-gold"></i>
            <span>إدارة المجموعات (Collections)</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.collections.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة مجموعة جديدة
            </a>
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
                    <div><i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}</div>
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
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">اسم المجموعة</th>
                        <th class="text-center">المنتجات</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($collections->count() > 0)
                        @foreach ($collections as $collection)
                            <tr data-id="{{ $collection->collection_id }}">
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $collection->collection_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $collection->collection_id }}</span></td>
                                <td class="text-center text-white fw-medium">{{ $collection->name }}</td>
                                <td class="text-center">
                                    <a href="{{ route('collectioncons.select_item', $collection->collection_id) }}"
                                        class="btn-salla-sm text-decoration-none px-3">
                                        <i class="fas fa-box me-1 text-gold"></i> عرض المنتجات
                                    </a>
                                </td>
                                <td class="text-center">
                                    <label class="salla-switch">
                                        <input type="checkbox" class="status-toggle-checkbox" 
                                            {{ $collection->is_active ? 'checked' : '' }}
                                            data-id="{{ $collection->collection_id }}"
                                            data-status="{{ $collection->is_active ? '1' : '0' }}">
                                        <span class="salla-slider"></span>
                                    </label>
                                    <span class="status-badge d-none" data-id="{{ $collection->collection_id }}" data-status="{{ $collection->is_active ? '1' : '0' }}"></span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.collections.edit', $collection->collection_id) }}"
                                           class="px-btn-icon px-btn-icon--edit" title="تعديل">
                                            <i class="fas fa-edit m-0"></i>
                                        </a>
                                        <button class="px-btn-icon px-btn-icon--delete table-delete-btn"
                                                data-id="{{ $collection->collection_id }}"
                                                data-name="{{ $collection->name }}" title="حذف">
                                            <i class="fas fa-trash-alt m-0"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-layer-group fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد مجموعات متاحة</h5>
                                    <p class="text-muted small">قم بإضافة مجموعة منتجات للبدء في تنظيم محتوى المتجر</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="px-4 pb-4">
            @if ($collections->count() > 0)
                <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-2" id="pagination-container">
                    <div class="px-data-footer border-0 bg-transparent py-0">
                        {{ $collections->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                    <div class="px-data-info d-none">
                        عرض <strong id="tableShowingFrom">{{ $collections->firstItem() ?? 0 }}</strong> - <strong id="tableShowingTo">{{ $collections->lastItem() ?? 0 }}</strong> من <strong id="tableTotalEntries">{{ $collections->total() }}</strong> تشكيلة
                    </div>
                </div>
            @endif
        </div>
    </div>

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}"></script>
    <script src="{{ asset('js/shared/swal.js') }}"></script>
    <script src="{{ asset('js/Admin/collections/delete_one.js') }}"></script>
    <script src="{{ asset('js/Admin/collections/delete_multiple.js') }}"></script>
    <script src="{{ asset('js/Admin/collections/change_active.js') }}"></script>
    <script src="{{ asset('js/Admin/collections/pagination.js') }}"></script>
@endsection

