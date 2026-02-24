@extends('layouts.admin')

@section('title')
    إدارة البنرات الإعلانية
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .banner-preview-img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 12px;
            border: 2px solid rgba(170, 131, 24, 0.2);
            padding: 10px;
            background: rgba(0,0,0,0.1);
            object-fit: contain;
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-image me-3 text-gold"></i>
            <div>
                <span>إدارة البنرات الإعلانية (Banners)</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">عرض وتعديل البنرات الترويجية والتحكم في حالتها بالموقع</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('Bannars.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة بنر جديد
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
                        <th class="text-center">الرابط/القسم</th>
                        <th class="text-center">الوصف</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($Bannars as $Bannar)
                        <tr>
                            <td>
                                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $Bannar->Bannar_id }}" onclick="clearAll()">
                            </td>
                            <td class="text-center"><span class="text-white-50 small">#{{ $Bannar->Bannar_id }}</span></td>
                            <td class="text-center">
                                <span class="text-gold fw-bold">{{ $Bannar->link }}</span>
                            </td>
                            <td class="text-center">
                                <span class="text-white-50 small">{{ Str::limit($Bannar->describe, 50) }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn-salla-sm" data-bs-toggle="modal" data-bs-target="#previewModal{{ $Bannar->Bannar_id }}" title="معاينة وتحديث">
                                        <i class="fas fa-eye text-gold"></i>
                                    </button>
                                    <a href="{{ route('Bannars.edit', $Bannar->Bannar_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $Bannar->Bannar_id }}" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Preview Modal --}}
                        <div class="modal fade" id="previewModal{{ $Bannar->Bannar_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content salla-card">
                                    <div class="modal-header border-gold-soft py-3 px-4">
                                        <h5 class="modal-title text-gold d-flex align-items-center">
                                            <i class="fas fa-info-circle me-2"></i> معاينة بنر: #{{ $Bannar->Bannar_id }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-5 text-center mb-4 mb-md-0">
                                                @if($Bannar->img)
                                                    <img src="{{ url('imgs/Bannars/', $Bannar->img) }}" class="banner-preview-img shadow-lg" />
                                                @else
                                                    <img src="{{ url('imgs/Bannars/avatar1.png') }}" class="banner-preview-img shadow-lg" />
                                                @endif
                                            </div>
                                            <div class="col-md-7">
                                                <div id="shoo{{ $Bannar->Bannar_id }}" class="mb-4">
                                                    @if (!$Bannar->is_active)
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-white-50">الحالة: محجوب (مخفي)</span>
                                                            <label class="salla-switch">
                                                                <input type="checkbox" onchange="shoo{{ $Bannar->Bannar_id }}()">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    @else
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-gold">الحالة: منشور (نشط)</span>
                                                            <label class="salla-switch">
                                                                <input type="checkbox" checked onchange="noshoo{{ $Bannar->Bannar_id }}()">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="mb-4">
                                                    <h6 class="text-gold small mb-2"><i class="fas fa-link me-1"></i> الرابط الحالي:</h6>
                                                    <div class="text-white-50 small">{{ $Bannar->link }}</div>
                                                </div>

                                                <div class="small text-white-50 mb-3">
                                                    <div class="mb-1">تاريخ النشر: {{ $Bannar->created_at }}</div>
                                                    <div class="mb-3">آخر تحديث: {{ $Bannar->updated_at }}</div>
                                                    <a href="{{ route('bannars.touch', $Bannar->Bannar_id) }}" class="btn btn-outline-gold btn-sm py-1 px-3">
                                                        <i class="fas fa-sync-alt me-1 small"></i> تحديث الطابع الزمني 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="border-gold-soft opacity-25 my-4">

                                        <div class="text-white">
                                            <h6 class="text-gold mb-2"><i class="fas fa-align-right me-2"></i> الوصف:</h6>
                                            <div class="p-3 bg-dark border border-gold-soft rounded small text-white-50">
                                                {{ $Bannar->describe }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function shoo{{ $Bannar->Bannar_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function () {
                                    document.getElementById("shoo{{ $Bannar->Bannar_id }}").innerHTML = this.responseText;
                                }
                                xhttp.open("GET", "{{ route('bannars.visible', $Bannar->Bannar_id) }}");
                                xhttp.send();
                            }
                            function noshoo{{ $Bannar->Bannar_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function () {
                                    document.getElementById("shoo{{ $Bannar->Bannar_id }}").innerHTML = this.responseText;
                                }
                                xhttp.open("GET", "{{ route('bannars.hidden', $Bannar->Bannar_id) }}");
                                xhttp.send();
                            }
                        </script>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $Bannar->Bannar_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف البنر <strong class="text-white">#{{ $Bannar->Bannar_id }}</strong>؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('Bannars.destroy', $Bannar->Bannar_id) }}" method="post">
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
