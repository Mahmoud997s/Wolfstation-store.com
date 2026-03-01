@extends('layouts.admin')
@section('title')
    إدارة اللغات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-globe me-3 text-gold"></i>
            <span>إدارة اللغات</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash-alt me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.languages.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة لغة جديدة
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
                        <th class="text-center" style="width: 80px;">#</th>
                        <th class="text-center">الاسم</th>
                        <th class="text-center">رمز اللغة</th>
                        <th class="text-center">اسم الموقع</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">آخر تحديث</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($languages->count() > 0)
                        @foreach ($languages as $language)
                            <tr data-id="{{ $language->id }}">
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $language->id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $language->id }}</span></td>
                                <td class="text-center">
                                    <div class="text-white fw-medium">{{ $language->name }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="text-gold fw-medium">{{ $language->ramz }}</span>
                                </td>
                                <td class="text-center text-white-50 small">{{ $language->name_site }}</td>
                                <td class="text-center">
                                    <label class="salla-switch">
                                        <input type="checkbox" class="status-toggle" 
                                            {{ $language->is_active ? 'checked' : '' }}
                                            data-id="{{ $language->id }}"
                                            data-model="language">
                                        <span class="salla-slider"></span>
                                    </label>
                                </td>
                                <td class="text-white-50 small">{{ $language->updated_at ? $language->updated_at->format('Y-m-d') : 'N/A' }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.languages.edit', $language->id) }}"
                                           class="px-btn-icon px-btn-icon--edit" title="تعديل">
                                            <i class="fas fa-edit m-0"></i>
                                        </a>
                                        <button class="px-btn-icon px-btn-icon--delete table-delete-btn"
                                                data-id="{{ $language->id }}" title="حذف">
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
                                    <i class="fas fa-language fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد لغات متاحة</h5>
                                    <p class="text-muted small">ابدأ بإضافة لغة جديدة لمتجرك</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-4">
            @include('admin.shared.pagination')
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/langs/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/langs/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/admin_status.js') }}?v={{ time() }}"></script>
@endsection
