@extends('layouts.admin')

@section('title')
    إدارة المجموعات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-layer-group me-3 text-gold"></i>
            <div>
                <span>إدارة المجموعات (Collections)</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تنظيم المنتجات في مجموعات مخصصة للعرض في الموقع</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('collections.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة مجموعة جديدة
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
                        <th class="text-center">اسم المجموعة</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">التوفر</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($collections as $collection)
                        <tr>
                            <td>
                                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $collection->collection_id }}" onclick="clearAll()">
                            </td>
                            <td class="text-center"><span class="text-white-50 small">#{{ $collection->collection_id }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('collectioncons.select_item', $collection->collection_id) }}" class="text-gold fw-medium hover-gold">
                                    {{ $collection->name }}
                                </a>
                            </td>
                            <td class="text-center">
                                <div id="shoo{{ $collection->collection_id }}">
                                    @if (!$collection->shoo)
                                        <label class="salla-switch" title="نشر">
                                            <input type="checkbox" onchange="shoo{{ $collection->collection_id }}()">
                                            <span class="slider round"></span>
                                        </label>
                                    @else
                                        <label class="salla-switch" title="إلغاء النشر">
                                            <input type="checkbox" checked onchange="noshoo{{ $collection->collection_id }}()">
                                            <span class="slider round"></span>
                                        </label>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <div id="instok{{ $collection->collection_id }}">
                                    @if (!$collection->instok)
                                        <label class="salla-switch" title="متاح">
                                            <input type="checkbox" onchange="instok{{ $collection->collection_id }}()">
                                            <span class="slider round"></span>
                                        </label>
                                    @else
                                        <label class="salla-switch" title="غير متاح">
                                            <input type="checkbox" checked onchange="noinstok{{ $collection->collection_id }}()">
                                            <span class="slider round"></span>
                                        </label>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button onclick="Preview{{ $collection->collection_id }}()" class="btn-salla-sm" title="معاينة">
                                        <i class="fas fa-eye text-gold"></i>
                                    </button>
                                    <a href="{{ route('collections.edit', $collection->collection_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $collection->collection_id }}" data-bs-toggle="modal" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Preview Logic --}}
                        <div class="Preview" id="Preview{{ $collection->collection_id }}">
                            <div class="content salla-card p-0 overflow-hidden" style="max-width: 600px;">
                                <button class="close text-white" style="top: 15px; left: 15px;" onclick="Close_Preview{{ $collection->collection_id }}()">
                                    <i class="fas fa-times"></i>
                                </button>
                                <div class="form_add text-center py-5 px-4 text-white">
                                    <h5 class="text-gold mb-3">{{ $collection->name }}</h5>
                                    <div class="text-white-50 small mb-4">كود المجموعة: #{{ $collection->collection_id }}</div>
                                    
                                    <div class="mb-4">
                                        @if ($collection->img)
                                            <img src="{{ url('imgs/collections/', $collection->img) }}" class="img-fluid rounded shadow-lg border border-gold-soft p-2" style="max-height: 250px;">
                                        @else
                                            <img src="{{ url('imgs/collections/avatar1.png') }}" class="img-fluid rounded shadow-lg border border-gold-soft p-2" style="max-height: 250px;">
                                        @endif
                                    </div>

                                    <div class="row g-3 mb-4 text-start">
                                        <div class="col-md-6">
                                            <div class="p-3 bg-dark border border-dark-soft rounded">
                                                <div class="text-white-50 small mb-1">تاريخ النشر</div>
                                                <div class="small">{{ $collection->created_at }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="p-3 bg-dark border border-dark-soft rounded">
                                                <div class="text-white-50 small mb-1">آخر تحديث</div>
                                                <div class="small">{{ $collection->updated_at }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-4 bg-dark border border-dark-soft rounded mb-4 text-start">
                                        <h6 class="text-gold mb-2 h6 small">بيانات SEO</h6>
                                        <div class="text-white small mb-1"><strong>العنوان:</strong> {{ $collection->name }}</div>
                                        <div class="text-white-50 small mb-1"><strong>الوصف:</strong> {{ $collection->describe }}</div>
                                        <div class="text-white-50 small"><strong>الكلمات:</strong> {{ $collection->kyword }}</div>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <a href='{{ route('collectioncons.touch', $collection->collection_id) }}' class='btn-salla'>
                                            <i class='fas fa-sync-alt me-2'></i> تحديث البيانات
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $collection->collection_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف المجموعة <strong class="text-white">{{ $collection->name }}</strong>؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('collections.destroy', $collection->collection_id) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn-salla-danger px-4">نعم، حذف</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function shoo{{ $collection->collection_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function() { document.getElementById("shoo{{ $collection->collection_id }}").innerHTML = this.responseText; }
                                xhttp.open("GET", "{{ route('collectioncons.visible', $collection->collection_id) }}");
                                xhttp.send();
                            }
                            function noshoo{{ $collection->collection_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function() { document.getElementById("shoo{{ $collection->collection_id }}").innerHTML = this.responseText; }
                                xhttp.open("GET", "{{ route('collectioncons.hidden', $collection->collection_id) }}");
                                xhttp.send();
                            }
                            function instok{{ $collection->collection_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function() { document.getElementById("instok{{ $collection->collection_id }}").innerHTML = this.responseText; }
                                xhttp.open("GET", "{{ route('collectioncons.in_stock', $collection->collection_id) }}");
                                xhttp.send();
                            }
                            function noinstok{{ $collection->collection_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function() { document.getElementById("instok{{ $collection->collection_id }}").innerHTML = this.responseText; }
                                xhttp.open("GET", "{{ route('collectioncons.out_of_stock', $collection->collection_id) }}");
                                xhttp.send();
                            }
                            function Preview{{ $collection->collection_id }}() { document.getElementById("Preview{{ $collection->collection_id }}").classList.add("Show_Preview"); }
                            function Close_Preview{{ $collection->collection_id }}() { document.getElementById("Preview{{ $collection->collection_id }}").classList.remove("Show_Preview"); }
                        </script>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

