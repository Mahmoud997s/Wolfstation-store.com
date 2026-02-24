@extends('layouts.admin')

@section('title')
    محتويات المجموعة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-link me-3 text-gold"></i>
            <div>
                <span>محتويات المجموعات (Items)</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إدارة المنتجات المرتبطة بالمجموعات المختلفة</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('collectioncons.create') }}" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة منتج لمجموعة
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
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">كود المنتج</th>
                        <th class="text-center">اسم المجموعة</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($collectioncons as $collectioncon)
                        <tr>
                            <td class="text-center"><span class="text-white-50 small">#{{ $collectioncon->collectioncon_id }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-gold-soft text-dark px-3">{{ $collectioncon->post_id }}</span>
                            </td>
                            <td class="text-center">
                                <span class="text-gold">{{ $collectioncon->collection_name ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                                <div id="shoo{{ $collectioncon->collectioncon_id }}">
                                    @if (!$collectioncon->shoo)
                                        <label class="salla-switch" title="نشر">
                                            <input type="checkbox" onchange="shoo{{ $collectioncon->collectioncon_id }}()">
                                            <span class="slider round"></span>
                                        </label>
                                    @else
                                        <label class="salla-switch" title="إلغاء النشر">
                                            <input type="checkbox" checked onchange="noshoo{{ $collectioncon->collectioncon_id }}()">
                                            <span class="slider round"></span>
                                        </label>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('collectioncons.edit', $collectioncon->collectioncon_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $collectioncon->collectioncon_id }}" data-bs-toggle="modal" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $collectioncon->collectioncon_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من فك ارتباط المنتج <strong class="text-white">#{{ $collectioncon->post_id }}</strong> عن المجموعة؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('collectioncons.destroy', $collectioncon->collectioncon_id) }}" method="post">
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
                            function shoo{{ $collectioncon->collectioncon_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function() { document.getElementById("shoo{{ $collectioncon->collectioncon_id }}").innerHTML = this.responseText; }
                                xhttp.open("GET", "{{ route('collectioncons.visible', $collectioncon->collectioncon_id) }}");
                                xhttp.send();
                            }
                            function noshoo{{ $collectioncon->collectioncon_id }}() {
                                const xhttp = new XMLHttpRequest();
                                xhttp.onload = function() { document.getElementById("shoo{{ $collectioncon->collectioncon_id }}").innerHTML = this.responseText; }
                                xhttp.open("GET", "{{ route('collectioncons.hidden', $collectioncon->collectioncon_id) }}");
                                xhttp.send();
                            }
                        </script>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
