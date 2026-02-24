@extends('layouts.admin')

@section('title')
    العروض التسويقية
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .offer-preview-img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 12px;
            border: 2px solid rgba(170, 131, 24, 0.2);
            padding: 10px;
            background: rgba(0,0,0,0.1);
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-percentage me-3 text-gold"></i>
            <div>
                <span>إدارة العروض التسويقية</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إدارة التخفيضات والعروض الخاصة على الموقع</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('offars.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة عرض جديد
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
                        <th class="text-center">القسم الرئيسي</th>
                        <th class="text-center">القسم الفرعي</th>
                        <th class="text-center">الماركة</th>
                        <th class="text-center">اسم العرض</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($offars as $offar)
                        <tr>
                            <td>
                                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $offar->offar_id }}" onclick="clearAll()">
                            </td>
                            <td class="text-center"><span class="text-white-50 small">#{{ $offar->offar_id }}</span></td>
                            <td class="text-center">
                                @foreach ($cats as $cat)
                                    @if($cat->cat_id == $offar->cat_id)
                                        <span class="badge bg-dark text-white-50 small border border-gold-soft">{{ $cat->name }}</span>
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-center text-white-50 small">
                                @foreach ($babs as $bab)
                                    @if($bab->bab_id == $offar->bab_id)
                                        {{ $bab->name }}
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-center text-white-50 small">
                                @foreach ($brands as $brand)
                                    @if($brand->brand_id == $offar->brand_id)
                                        {{ $brand->name }}
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-center">
                                <span class="text-gold fw-bold">{{ $offar->name }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn-salla-sm" data-bs-toggle="modal" data-bs-target="#previewModal{{ $offar->offar_id }}" title="معاينة">
                                        <i class="fas fa-eye text-gold"></i>
                                    </button>
                                    <a href="{{ route('offars.edit', $offar->offar_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $offar->offar_id }}" data-bs-toggle="modal" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Preview Modal --}}
                        <div class="modal fade" id="previewModal{{ $offar->offar_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content salla-card">
                                    <div class="modal-header border-gold-soft py-3 px-4">
                                        <h5 class="modal-title text-gold d-flex align-items-center">
                                            <i class="fas fa-info-circle me-2"></i> تفاصيل العرض: {{ $offar->name }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-5 text-center mb-4 mb-md-0">
                                                @if($offar->img)
                                                    <img src="{{ url('imgs/offars/', $offar->img) }}" class="offer-preview-img shadow-lg">
                                                @else
                                                    <img src="{{ url('imgs/offars/avatar1.png') }}" class="offer-preview-img shadow-lg">
                                                @endif
                                            </div>
                                            <div class="col-md-7">
                                                <div id="shoo{{ $offar->offar_id }}" class="mb-4">
                                                    @if(!$offar->is_active)
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-white-50">الحالة: محجوب</span>
                                                            <label class="salla-switch">
                                                                <input type="checkbox" onchange="shoo{{ $offar->offar_id }}()">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    @else
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-gold">الحالة: منشور</span>
                                                            <label class="salla-switch">
                                                                <input type="checkbox" checked onchange="noshoo{{ $offar->offar_id }}()">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="mb-4 d-flex gap-3 flex-wrap">
                                                    <a href="{{ route('offars.touch', $offar->offar_id) }}" class="btn-salla-sm py-2 px-3">
                                                        <i class="fas fa-check me-1"></i> تحديث الترتيب
                                                    </a>
                                                    <a href="{{ route('offars.edit', $offar->offar_id) }}" class="btn-salla-sm py-2 px-3">
                                                        <i class="fas fa-edit me-1"></i> تعديل البيانات
                                                    </a>
                                                </div>

                                                <div class="small text-white-50">
                                                    <div class="mb-1"><i class="far fa-calendar-alt me-2 text-gold"></i> تاريخ النشر: {{ $offar->created_at }}</div>
                                                    <div><i class="far fa-clock me-2 text-gold"></i> آخر تحديث: {{ $offar->updated_at }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <hr class="border-gold-soft opacity-25 my-4">
                                        
                                        <div class="text-white">
                                            <h6 class="text-gold mb-3"><i class="fas fa-align-right me-2"></i> المحتوى والوصف:</h6>
                                            <div class="mb-3" style="line-height: 1.8; opacity: 0.9;">
                                                {!! $offar->text !!}
                                            </div>
                                            @if($offar->describe)
                                                <div class="p-3 bg-dark border border-gold-soft rounded small text-white-50">
                                                    <strong>وصف SEO:</strong> {{ $offar->describe }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function shoo{{ $offar->offar_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function () {
                                    document.getElementById("shoo{{ $offar->offar_id }}").innerHTML = this.responseText;
                                }
                                xhttp.open("GET", "{{ route('offars.visible', $offar->offar_id) }}");
                                xhttp.send();
                            }
                            function noshoo{{ $offar->offar_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function () {
                                    document.getElementById("shoo{{ $offar->offar_id }}").innerHTML = this.responseText;
                                }
                                xhttp.open("GET", "{{ route('offars.hidden', $offar->offar_id) }}");
                                xhttp.send();
                            }
                        </script>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $offar->offar_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف العرض <strong class="text-white">{{ $offar->name }}</strong>؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('offars.destroy', $offar->offar_id) }}" method="post">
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
