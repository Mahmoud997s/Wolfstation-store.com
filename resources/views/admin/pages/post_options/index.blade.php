@extends('layouts.admin')

@section('title', '')

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <meta name="post-id" content="{{ $post->post_id }}">
    
    <section class="admin-page">
        {{-- Page Header --}}
        <header class="admin-page__header">
            <div class="admin-page__title-group">
                <h1 class="admin-page__title">
                    <i class="fas fa-cogs text-gold"></i>
                    <span>إدارة خيارات المنتج: {{ $post->name }}</span>
                </h1>
                <p class="admin-page__subtitle">كود المنتج: #{{ $post->post_id }} | إدارة خيارات التخصيص والأسعار</p>
            </div>
            <div class="admin-page__actions">
                <a href="{{ route('admin.posts.index') }}" class="btn-salla-danger d-flex align-items-center">
                    <i class="fas fa-arrow-right me-2"></i> العودة للمنتجات
                </a>
                <a href="{{ route('admin.posts.options.create', $post->post_id) }}" class="btn-salla d-flex align-items-center">
                    <i class="fas fa-plus me-2"></i> إضافة خيار جديد
                </a>
            </div>
        </header>

        {{-- Main Content Card --}}
        <div class="ws-card ws-card--glass">
            <div class="ws-card__head">
                <h3 class="ws-card__title">
                    <i class="fas fa-table"></i> قائمة الخيارات المتاحة
                </h3>
                <div class="d-flex gap-2">
                    <button id="tableBulkDelete" class="btn-salla-danger btn-sm d-flex align-items-center" disabled>
                        <i class="fas fa-trash me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
                    </button>
                </div>
            </div>
            
            <div class="ws-card__body">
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
                                <input type="text" id="tableSearch" class="salla-input w-100 ps-5" placeholder="ابحث في الخيارات...">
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
                    <div class="table-responsive">
                        <table id="dataTable" class="salla-table"
                            data-select-all="tableSelectAll" data-bulk-delete-btn="tableBulkDelete"
                            data-selected-count="tableSelectedCount">
                            <thead>
                                <tr>
                                    <th width="40"><input type="checkbox" class="form-check-input" id="tableSelectAll"></th>
                                    <th class="sortable">#</th>
                                    <th class="sortable">اسم الخيار</th>
                                    <th class="sortable">النوع</th>
                                    <th class="sortable">الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($postOptions as $postOption)
                                    <tr data-id="{{ $postOption->id }}">
                                        <td>
                                            <input class="form-check-input table-checkbox" type="checkbox" value="{{ $postOption->id }}">
                                        </td>
                                        <td>{{ $postOption->id }}</td>
                                        <td class="fw-bold">{{ $postOption->name }}</td>
                                        <td>
                                            @php
                                                $typeLabels = [
                                                    'options' => 'خيارات',
                                                    'input' => 'حقل نصي',
                                                    'select' => 'قائمة منسدلة',
                                                ];
                                            @endphp
                                            <span class="badge" style="background: rgba(170, 131, 24, 0.2); color: #aa8318; border: 1px solid rgba(170, 131, 24, 0.3);">
                                                {{ $typeLabels[$postOption->type] ?? $postOption->type }}
                                            </span>
                                        </td>
                                        <td>
                                            <label class="salla-switch" title="حالة الخيار">
                                                <input class="status-toggle" type="checkbox" 
                                                    data-id="{{ $postOption->id }}" 
                                                    data-model="option"
                                                    {{ $postOption->is_active ? 'checked' : '' }}>
                                                <span class="salla-slider"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="{{ route('admin.posts.options.edit', [$post->post_id, $postOption->id]) }}"
                                                   class="px-btn-icon px-btn-icon--edit" title="تعديل">
                                                    <i class="fas fa-edit m-0"></i>
                                                </a>
                                                <button class="px-btn-icon px-btn-icon--delete table-delete-btn"
                                                        data-id="{{ $postOption->id }}" data-name="{{ $postOption->name }}" title="حذف">
                                                    <i class="fas fa-trash-alt m-0"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-results">
                                        <td colspan="6" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-cogs fa-4x text-white-50 mb-3 opacity-25"></i>
                                                <p class="mb-0 text-white-50">لا توجد خيارات متاحة هذا المنتج حالياً</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="pagination-container" class="salla-pagination-container mt-4">
                    @if ($postOptions->count() > 0)
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div id="info-container" class="text-white-50 small d-none">
                                عرض <strong>{{ $postOptions->firstItem() }}</strong> إلى
                                <strong>{{ $postOptions->lastItem() }}</strong>
                                من أصل <strong>{{ $postOptions->total() }}</strong> خيار
                            </div>
                            <div class="d-flex align-items-center gap-3 ms-auto">
                                @include('admin.pages.post_options.partial.pagination')
                                
                                <div class="dropdown">
                                    <button class="salla-select bg-dark text-white border-gold-light dropdown-toggle px-3 py-1" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" id="perPageToggle" style="font-size: 0.85rem;">
                                        {{ $postOptions->perPage() }} لكل صفحة
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark border-gold">
                                        <li><a class="dropdown-item per-page-item" href="#" data-per-page="10">10 لكل صفحة</a></li>
                                        <li><a class="dropdown-item per-page-item" href="#" data-per-page="25">25 لكل صفحة</a></li>
                                        <li><a class="dropdown-item per-page-item" href="#" data-per-page="50">50 لكل صفحة</a></li>
                                        <li><a class="dropdown-item per-page-item" href="#" data-per-page="100">100 لكل صفحة</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

    {{-- Script Files --}}
@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/sort.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post_options/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post_options/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/admin_status.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post_options/pagination.js') }}?v={{ time() }}"></script>
@endsection
