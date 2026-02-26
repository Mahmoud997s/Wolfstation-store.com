@extends('layouts.admin')
@section('title')
    إدارة المنتجات (Master Prototype)
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')

    {{-- Master Header Section --}}
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-box-open me-3 text-gold"></i>
            <span>إدارة المنتجات</span>
            <span class="ms-3 badge border-gold-light text-gold-light fs-tiny" style="border: 1px solid; background: transparent;">{{ $posts->total() }} منتج</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="tableBulkDelete" class="btn-salla-danger" disabled>
                <i class="fas fa-trash-alt me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <a href="{{ route('admin.posts.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة منتج جديد
            </a>
        </div>
    </div>

    {{-- Main Content Panel --}}
    <div class="salla-card p-0">
        @if (session('success'))
            <div class="alert alert-success bg-dark border-success text-success mx-4 mt-4" role="alert" dir="rtl">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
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
                        <th style="width: 80px;">#</th>
                        <th>اسم المنتج</th>
                        <th>القسم الرئيسي</th>
                        <th>القسم الفرعي</th>
                        <th style="width: 100px;">الحالة</th>
                        <th style="width: 120px;">الأكثر مبيعاً</th>
                        <th style="width: 150px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($posts->count() > 0)
                        @foreach ($posts as $post)
                            <tr data-id="{{ $post->post_id }}">
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $post->post_id }}">
                                </td>
                                <td><span class="text-gold-light">#{{ $post->post_id }}</span></td>
                                <td class="text-start ps-4">
                                    <div class="fw-bold text-white">{{ $post->name }}</div>
                                </td>
                                <td>
                                    @php
                                        $cat = $cats->where('cat_id', $post->bab && $post->bab->category ? $post->bab->category->cat_id : null)->first();
                                    @endphp
                                    <span class="text-gold-light">{{ $cat->name ?? 'لا يوجد' }}</span>
                                </td>
                                <td>
                                    @php
                                        $bab = $babs->where('bab_id', $post->bab_id)->first();
                                    @endphp
                                    <span class="text-white-50 small">{{ $bab->name ?? 'لا يوجد' }}</span>
                                </td>
                                <td>
                                    <label class="salla-switch" title="حالة المنتج">
                                        <input class="status-toggle" type="checkbox" 
                                            data-id="{{ $post->post_id }}" 
                                            data-model="post" 
                                            data-column="is_active"
                                            {{ $post->is_active ? 'checked' : '' }}>
                                        <span class="salla-slider"></span>
                                    </label>
                                </td>
                                <td>
                                    <label class="salla-switch" title="الأكثر مبيعاً">
                                        <input class="status-toggle" type="checkbox" 
                                            data-id="{{ $post->post_id }}" 
                                            data-model="post" 
                                            data-column="is_best_seller"
                                            {{ $post->is_best_seller ? 'checked' : '' }}>
                                        <span class="salla-slider"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <div class="dropdown">
                                            <button class="btn-salla py-1 px-2" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-dark border-gold-light">
                                                <li><a class="dropdown-item" href="{{ route('admin.posts.edit', $post->post_id) }}"><i class="fas fa-edit text-warning me-2"></i> تعديل</a></li>
                                                <li><a class="dropdown-item" href="{{ route('admin.posts.options.index', $post->post_id) }}"><i class="fas fa-list text-success me-2"></i> خيارات</a></li>
                                                <li><a class="dropdown-item" href="{{ route('addnewimg', $post->post_id) }}"><i class="fas fa-images text-info me-2"></i> صور</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item text-danger table-delete-btn" data-id="{{ $post->post_id }}" data-name="{{ $post->name }}">
                                                        <i class="fas fa-trash-alt me-2"></i> حذف
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                        <a href="{{ route('admin.posts.edit', $post->post_id) }}" class="btn-salla py-1 px-2" title="تعديل">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8">
                                <div class="salla-empty">
                                    <i class="fas fa-box-open"></i>
                                    <h5>لا توجد منتجات متاحة</h5>
                                    <p>ابدأ بإضافة أول منتج لمتجرك</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="px-4 pb-4">
            @if ($posts->count() > 0)
                <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-2">
                    <div class="px-data-footer border-0 bg-transparent py-0">
                        {{ $posts->links('pagination::bootstrap-5') }}
                    </div>
                    <div class="px-data-info d-none">
                        عرض <strong id="tableShowingFrom">{{ $posts->firstItem() }}</strong> - <strong id="tableShowingTo">{{ $posts->lastItem() }}</strong> من <strong id="tableTotalEntries">{{ $posts->total() }}</strong> منتج
                    </div>
                </div>
            @endif
        </div>
    </div>

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/posts/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/posts/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/admin_status.js') }}?v={{ time() }}"></script>
@endsection
