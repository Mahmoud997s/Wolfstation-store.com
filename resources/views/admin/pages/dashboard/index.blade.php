@extends('layouts.admin')
@section('title')
    إدارة الصفحة الرئيسية
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-home me-3 text-gold"></i>
            <span>قائمة الصفحات الرئيسية</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash-alt me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.dashboard.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة صفحة جديدة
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
                        <th class="text-center">اللغة</th>
                        <th class="text-center">العنوان</th>
                        <th class="text-center">آخر تحديث</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                        @if ($homes->count() > 0)
                            @foreach ($homes as $home)
                                <tr data-id="{{ $home->id }}">
                                    <td>
                                        <input class="px-checkbox table-checkbox" type="checkbox"
                                            value="{{ $home->id }}">
                                    </td>
                                    <td class="text-center"><span class="text-white-50 small">#{{ $home->id }}</span></td>
                                    <td class="text-center text-gold small">
                                        @foreach ($languages as $language)
                                            @if ($home->language_id == $language->id)
                                                {{ $language->name }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="text-center text-white fw-medium">{{ $home->title }}</td>
                                    <td class="text-center text-white-50 small">{{ $home->updated_at ? $home->updated_at->format('Y-m-d') : 'N/A' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.dashboard.edit', $home->id) }}"
                                               class="px-btn-icon px-btn-icon--edit" title="تعديل">
                                                <i class="fas fa-edit m-0"></i>
                                            </a>
                                            <button class="px-btn-icon px-btn-icon--delete table-delete-btn"
                                                    data-id="{{ $home->id }}" title="حذف">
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
                                        <i class="fas fa-folder-open fa-3x text-gold opacity-25 mb-3"></i>
                                        <h5 class="text-white-50">لا توجد صفحات رئيسية متاحة</h5>
                                        <p class="text-muted small">ابدأ بإضافة أول صفحة للمتجر</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 pb-4">
                <div id="pagination-container">
                    @include('admin.shared.pagination')
                </div>
            </div>
    </div>
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    
    <script src="{{ asset('js/shared/sort.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/dashboard/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/dashboard/delete_multiple.js') }}?v={{ time() }}"></script>
@endsection
