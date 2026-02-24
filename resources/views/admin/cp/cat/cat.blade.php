@extends('layouts.admin')

@section('title')
    الأقسام الرئيسية
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .cat-preview-img {
            width: 100%;
            max-width: 250px;
            height: auto;
            border-radius: 12px;
            border: 2px solid rgba(170, 131, 24, 0.2);
            padding: 10px;
            background: rgba(0,0,0,0.1);
        }
        .cat-stat-link {
            text-decoration: none;
            color: #aa8318;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .cat-stat-link:hover {
            color: #fff;
            text-shadow: 0 0 5px rgba(170, 131, 24, 0.5);
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-th-large me-3 text-gold"></i>
            <div>
                <span>إدارة الأقسام الرئيسية (Categories)</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إدارة التصنيفات الرئيسية للمتجر والتنقل السريع بين الأقسام الفرعية والماركات</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('cats.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة قسم رئيسي
            </a>
        </div>
    </div>

    <div class="salla-card p-0">
        <div class="px-4 pt-4 pb-2">
            @include('admin.shared.searchBar')
        </div>

        <div class="salla-table-wrap mx-4 mb-4">
            <table id="datatablesSimple" class="salla-table text-center">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">القسم</th>
                        <th class="text-center">روابط سريعة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cats as $cat)
                        <tr>
                            <td>
                                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $cat->cat_id }}" onclick="clearAll()">
                            </td>
                            <td class="text-center"><span class="text-white-50 small">#{{ $cat->cat_id }}</span></td>
                            <td class="text-center">
                                <span class="text-gold fw-bold">{{ $cat->name }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex flex-wrap justify-content-center gap-3">
                                    <a href="{{ route('babs.filter', $cat->cat_id) }}" class="cat-stat-link"><i class="fas fa-folder-open me-1"></i> الأقسام الفرعية</a>
                                    <a href="{{ route('brands.filter', $cat->cat_id) }}" class="cat-stat-link"><i class="fas fa-tags me-1"></i> الماركات</a>
                                    <a href="{{ route('posts.filter', $cat->cat_id) }}" class="cat-stat-link"><i class="fas fa-box me-1"></i> المنتجات</a>
                                    <a href="{{ route('offars.filter', $cat->cat_id) }}" class="cat-stat-link"><i class="fas fa-percent me-1"></i> العروض</a>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn-salla-sm" data-bs-toggle="modal" data-bs-target="#previewModal{{ $cat->cat_id }}" title="معاينة">
                                        <i class="fas fa-eye text-gold"></i>
                                    </button>
                                    <a href="{{ route('cats.edit', $cat->cat_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $cat->cat_id }}" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Preview Modal --}}
                        <div class="modal fade" id="previewModal{{ $cat->cat_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content salla-card">
                                    <div class="modal-header border-gold-soft py-3 px-4">
                                        <h5 class="modal-title text-gold d-flex align-items-center">
                                            <i class="fas fa-info-circle me-2"></i> تفاصيل القسم: {{ $cat->name }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-5 text-center mb-4 mb-md-0">
                                                @if ($cat->img)
                                                    <img src="{{ url('imgs/cats/', $cat->img) }}" class="cat-preview-img shadow-lg" />
                                                @else
                                                    <img src="{{ url('imgs/cats/avatar1.png') }}" class="cat-preview-img shadow-lg" />
                                                @endif
                                            </div>
                                            <div class="col-md-7">
                                                <div id="shoo{{ $cat->cat_id }}" class="mb-4">
                                                    @if (!$cat->is_active)
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-white-50">الحالة: محجوب (مخفي)</span>
                                                            <label class="salla-switch">
                                                                <input type="checkbox" onchange="shoo{{ $cat->cat_id }}()">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    @else
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-gold">الحالة: منشور (نشط)</span>
                                                            <label class="salla-switch">
                                                                <input type="checkbox" checked onchange="noshoo{{ $cat->cat_id }}()">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="small text-white-50 mb-3">
                                                    <div class="mb-1"><i class="far fa-calendar-alt me-2 text-gold"></i> تاريخ الإنشاء: {{ $cat->created_at }}</div>
                                                    <div class="mb-3"><i class="far fa-clock me-2 text-gold"></i> آخر تحديث: {{ $cat->updated_at }}</div>
                                                    <a href="{{ route('cats.touch', $cat->cat_id) }}" class="btn btn-outline-gold btn-sm py-1 px-3">
                                                        <i class="fas fa-sync-alt me-1 small"></i> تحديث الطابع الزمني 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <hr class="border-gold-soft opacity-25 my-4">
                                        
                                        <div class="text-white">
                                            <h6 class="text-gold mb-3"><i class="fas fa-align-right me-2"></i> المحتوى والوصف:</h6>
                                            <div class="mb-3" style="line-height: 1.8; opacity: 0.9;">
                                                {!! $cat->text !!}
                                            </div>
                                            <div class="row mt-4 g-3">
                                                <div class="col-md-6">
                                                    <div class="p-3 bg-dark border border-gold-soft rounded small text-white-50 h-100">
                                                        <strong class="text-gold d-block mb-1">وصف SEO:</strong> 
                                                        {{ $cat->describe ?? 'لا يوجد وصف مخصص' }}
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="p-3 bg-dark border border-gold-soft rounded small text-white-50 h-100">
                                                        <strong class="text-gold d-block mb-1">كلمات SEO:</strong> 
                                                        {{ $cat->kyword ?? 'لا توجد كلمات مفتاحية' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function shoo{{ $cat->cat_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function () {
                                    document.getElementById("shoo{{ $cat->cat_id }}").innerHTML = this.responseText;
                                }
                                xhttp.open("GET", "{{ route('cats.visible', $cat->cat_id) }}");
                                xhttp.send();
                            }
                            function noshoo{{ $cat->cat_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function () {
                                    document.getElementById("shoo{{ $cat->cat_id }}").innerHTML = this.responseText;
                                }
                                xhttp.open("GET", "{{ route('cats.hidden', $cat->cat_id) }}");
                                xhttp.send();
                            }
                        </script>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $cat->cat_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف القسم الرئيسي <strong class="text-white">{{ $cat->name }}</strong>؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('cats.destroy', $cat->cat_id) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn-salla-danger px-4">تأكيد الحذف</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection