@extends('layouts.admin')

@section('title')
    الماركات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-tag me-3 text-gold"></i>
            <div>
                <span>إدارة الماركات والبراندات</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إدارة العلامات التجارية المرتبطة بالأقسام</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('brands.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة ماركة جديدة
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
                        <th class="text-center">الماركة</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brands as $brand)
                        <tr>
                            <td>
                                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $brand->brand_id }}" onclick="clearAll()">
                            </td>
                            <td class="text-center"><span class="text-white-50 small">#{{ $brand->brand_id }}</span></td>
                            <td class="text-center">
                                @foreach ($cats as $cat)
                                    @if ($brand->cat_id == $cat->cat_id)
                                        <span class="badge bg-dark border border-gold-soft text-gold px-3 py-2 rounded-pill small">
                                            {{ $cat->name }}
                                        </span>
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    @if($brand->img)
                                        <img src="{{ url('imgs/brands/', $brand->img) }}" class="rounded-circle me-2 border border-dark" style="width: 35px; height: 35px; object-fit: cover;">
                                    @endif
                                    <span class="text-white fw-bold">{{ $brand->name }}</span>
                                </div>
                            </td>
                            <td class="text-center" id="shoo{{ $brand->brand_id }}">
                                <label class="salla-switch" title="{{ $brand->is_active ? 'إلغاء النشر' : 'نشر' }}">
                                    <input type="checkbox" class="status-toggle" 
                                        {{ $brand->is_active ? 'checked' : '' }}
                                        onchange="{{ $brand->is_active ? 'noshoo'.$brand->brand_id.'()' : 'shoo'.$brand->brand_id.'()' }}">
                                    <span class="salla-slider"></span>
                                </label>
                                <script>
                                    function shoo{{ $brand->brand_id }}() {
                                        const xhttp = new XMLHttpRequest();
                                        xhttp.onload = function () {
                                            document.getElementById("shoo{{ $brand->brand_id }}").innerHTML = this.responseText;
                                        }
                                        xhttp.open("GET", "{{ route('brands.visible', $brand->brand_id) }}");
                                        xhttp.send();
                                    }
                                    function noshoo{{ $brand->brand_id }}() {
                                        const xhttp = new XMLHttpRequest();
                                        xhttp.onload = function () {
                                            document.getElementById("shoo{{ $brand->brand_id }}").innerHTML = this.responseText;
                                        }
                                        xhttp.open("GET", "{{ route('brands.hidden', $brand->brand_id) }}");
                                        xhttp.send();
                                    }
                                </script>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button onclick="Preview{{ $brand->brand_id }}()" class="btn-salla-sm" title="معاينة">
                                        <i class="fas fa-eye text-gold"></i>
                                    </button>
                                    <a href="{{ route('brands.edit', $brand->brand_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $brand->brand_id }}" data-bs-toggle="modal" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Preview Logic --}}
                        <div class="Preview" id="Preview{{ $brand->brand_id }}">
                            <div class="content salla-card p-0 overflow-hidden" style="max-width: 500px;">
                                <button class="close text-white" style="top: 15px; left: 15px;" onclick="Close_Preview{{ $brand->brand_id }}()"><i class="fas fa-times"></i></button>
                                <div class="form_add text-center py-5 px-4">
                                    <div class="mx-auto mb-4 border border-gold-soft rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: rgba(170,131,24,0.05);">
                                        <i class="fas fa-tag fa-2x text-gold"></i>
                                    </div>
                                    <h5 class="text-white mb-1">{{ $brand->name }}</h5>
                                    <div class="text-white-50 small mb-4">ID: #{{ $brand->brand_id }}</div>
                                    
                                    <div class="mb-4">
                                        @if($brand->img)
                                            <img src="{{ url('imgs/brands/', $brand->img) }}" class="img-fluid rounded shadow-lg border border-dark" style="max-height: 200px;">
                                        @else
                                            <img src="{{ url('imgs/brands/avatar1.png') }}" class="img-fluid rounded shadow-lg border border-dark" style="max-height: 200px;">
                                        @endif
                                    </div>

                                    <div class="p-3 border border-dark rounded-3 bg-dark mb-4 text-start">
                                        <div class="text-white-50 small mb-1">الوصف المختصر</div>
                                        <div class="text-white small">{{ $brand->describe }}</div>
                                    </div>

                                    <div class="d-grid">
                                        <a href="{{ route('brands.touch', $brand->brand_id) }}" class="btn-salla">
                                            <i class="fas fa-sync-alt me-2"></i> تحديث البيانات
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $brand->brand_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف الماركة <strong class="text-white">{{ $brand->name }}</strong>؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('brands.destroy', $brand->brand_id) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn-salla-danger px-4">تأكيد الحذف</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function Preview{{ $brand->brand_id }}() {
                                document.getElementById("Preview{{ $brand->brand_id }}").classList.add("Show_Preview");
                            }
                            function Close_Preview{{ $brand->brand_id }}() {
                                document.getElementById("Preview{{ $brand->brand_id }}").classList.remove("Show_Preview");
                            }
                        </script>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection


@endsection
