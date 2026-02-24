@extends('layouts.admin')
@section('title')
    إدارة المنتجات
@endsection

@section('head')
    <style>
        .actions-btn {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
            border-radius: 8px;
            padding: 6px 12px;
            transition: all 0.3s;
        }

        .actions-btn:hover {
            background: #e2e6ea;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .dropdown-menu-custom {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 10px;
        }

        .dropdown-menu-custom .dropdown-item {
            border-radius: 8px;
            padding: 8px 15px;
            margin-bottom: 4px;
            transition: all 0.2s;
        }

        .dropdown-menu-custom .dropdown-item:hover {
            background-color: #f1f3f5;
            color: #0d6efd;
        }

        .dropdown-item.text-danger:hover {
            background-color: #fee2e2;
            color: #dc3545 !important;
        }

        /* Modern Glassmorphism Switch */
        .glass-switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 24px;
            margin: 0;
            vertical-align: middle;
        }
        
        .glass-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .glass-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e9ecef;
            transition: .4s;
            border-radius: 34px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .glass-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        input:checked + .glass-slider {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        input:checked + .glass-slider.warning-bg {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }
        
        input:checked + .glass-slider:before {
            transform: translateX(22px);
        }

        .badge-custom {
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 500;
        }

        .table-custom th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
        }
        .table-custom td {
            vertical-align: middle;
        }
    </style>
@endsection

@section('app')
    <div class="container-fluid py-4" dir="rtl">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark"><i class="fas fa-box text-primary me-2"></i> إدارة المنتجات</h2>
                    <p class="text-muted">مراقبة، إضافة، وتعديل منتجات المتجر</p>
                </div>
                <div>
                    <a href="{{ route('posts.create') }}" class="btn btn-primary px-4 py-2" style="border-radius: 8px;">
                        <i class="fas fa-plus me-1"></i> إضافة منتج جديد
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow:hidden;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المنتج</th>
                                <th>القسم/الماركة</th>
                                <th class="text-center">الحالة (نشر)</th>
                                <th class="text-center">الأكثر مبيعاً</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($posts as $post)
                                <tr>
                                    <td class="text-muted fw-bold">{{ $post->post_id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($post->img)
                                                <img src="{{ url('imgs/posts/'.$post->img) }}" alt="product" class="rounded me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('postcons.show', $post->post_id) }}" class="text-dark fw-bold text-decoration-none">
                                                    {{ Str::limit($post->name, 40) }}
                                                </a>
                                                <div class="text-muted small">
                                                    ID: {{ $post->post_id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark badge-custom mb-1 border">
                                            @foreach ($cats as $cat)
                                                @if ($post->cat_id == $cat->cat_id) <i class="fas fa-folder text-warning me-1"></i> {{ $cat->name }} @endif
                                            @endforeach
                                        </span>
                                        <br>
                                        <span class="text-muted small">
                                            @foreach ($brands as $brand)
                                                @if ($post->brand_id == $brand->brand_id) <i class="fas fa-tag me-1"></i> {{ $brand->name }} @endif
                                            @endforeach
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div id="shoo{{ $post->post_id }}">
                                            <label class="glass-switch" title="نشر / إخفاء">
                                                <input type="checkbox" onchange="togglePublish{{ $post->post_id }}()" {{ $post->is_active ? 'checked' : '' }}>
                                                <span class="glass-slider"></span>
                                            </label>
                                        </div>
                                        <script>
                                            function togglePublish{{ $post->post_id }}() {
                                                const xhttp = new XMLHttpRequest();
                                                const url = "{{ $post->is_active ? route('posts.hidden', $post->post_id) : route('posts.visible', $post->post_id) }}";
                                                xhttp.open("GET", url);
                                                xhttp.send();
                                                // Optional: Add a small toast notification here
                                            }
                                        </script>
                                    </td>
                                    <td class="text-center">
                                        <div id="best_seller{{ $post->post_id }}">
                                            <label class="glass-switch" title="الأكثر مبيعاً">
                                                <input type="checkbox" onchange="toggleBestSeller{{ $post->post_id }}()" {{ $post->is_best_seller ? 'checked' : '' }}>
                                                <span class="glass-slider warning-bg"></span>
                                            </label>
                                        </div>
                                        <script>
                                            function toggleBestSeller{{ $post->post_id }}() {
                                                const xhttp = new XMLHttpRequest();
                                                const url = "{{ $post->is_best_seller ? route('posts.no_best_seller', $post->post_id) : route('posts.best_seller', $post->post_id) }}";
                                                xhttp.open("GET", url);
                                                xhttp.send();
                                            }
                                        </script>
                                    </td>
                                    <td class="text-center">
                                        <!-- Actions Dropdown -->
                                        <div class="dropdown">
                                            <button class="actions-btn dropdown-toggle" type="button" id="actionsMenu{{ $post->post_id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom text-end" aria-labelledby="actionsMenu{{ $post->post_id }}">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('posts.edit', $post->post_id) }}">
                                                        <i class="fas fa-edit text-warning ms-2"></i> تعديل بيانات المنتج
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('addnewimg', $post->post_id) }}">
                                                        <i class="fas fa-images text-info ms-2"></i> إدارة صور المعرض (Gallery)
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('postcons.show', $post->post_id) }}">
                                                        <i class="fas fa-eye text-primary ms-2"></i> استعراض المنتج
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item text-danger w-100 text-end" data-bs-target="#deleteModal{{ $post->post_id }}" data-bs-toggle="modal">
                                                        <i class="fas fa-trash-alt ms-2"></i> حذف المنتج
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $post->post_id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                                                    <div class="modal-header border-0 pb-0">
                                                        <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center p-4">
                                                        <i class="fas fa-exclamation-circle text-danger mb-3" style="font-size: 4rem;"></i>
                                                        <h4 class="fw-bold mb-2">تأكيد الحذف صيانة!</h4>
                                                        <p class="text-muted">هل أنت متأكد من رغبتك في حذف المنتج ({{ $post->name }})؟ هذا الإجراء لا يمكن التراجع عنه.</p>
                                                    </div>
                                                    <div class="modal-footer border-0 justify-content-center pt-0 pb-4">
                                                        <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">إلغاء</button>
                                                        <form action="{{ route('posts.destroy', $post->post_id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger px-4 rounded-pill">تأكيد الحذف</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
