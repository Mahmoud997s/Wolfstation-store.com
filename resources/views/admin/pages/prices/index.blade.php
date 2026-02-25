@extends('layouts.admin')

@section('title')
    إدارة الأسعار
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-tags me-3 text-gold"></i>
            <span>إدارة الأسعار (قائمة أسعار المنتجات)</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger d-flex align-items-center" disabled>
                <i class="fas fa-trash me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.prices.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة سعر جديد
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        @if (session('success'))
            <div class="alert alert-salla-success mb-4 p-3">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-salla-danger mb-4 p-3">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="salla-toolbar mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="position-relative">
                        <input type="text" id="tableSearch" class="salla-input w-100 ps-5" placeholder="ابحث عن منتج أو سعر...">
                        <i class="fas fa-search position-absolute text-gold" style="right: 15px; top: 50%; transform: translateY(-50%);"></i>
                    </div>
                </div>
                <div class="col-md-3 ms-auto d-flex align-items-center justify-content-end gap-2">
                    <span class="text-white-50 small">عرض:</span>
                    <select id="tableEntries" class="salla-select bg-dark text-white border-gold-light" style="width: 80px;">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="table-container">
            @include('admin.pages.prices.partial.table')
        </div>

        <div class="salla-pagination-container mt-4" id="pagination-container">
            @include('admin.pages.prices.partial.pagination')
            @include('admin.pages.prices.partial.info')
        </div>
    </div>

    {{-- Script Files --}}
@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    
    <script src="{{ asset('js/shared/sort.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/prices/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/prices/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/prices/change_active.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/prices/pagination.js') }}?v={{ time() }}"></script>
@endsection
