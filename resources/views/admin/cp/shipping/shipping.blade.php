@extends('layouts.admin')

@section('title')
    خيارات الشحن
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-truck me-3 text-gold"></i>
            <div>
                <span>إدارة خيارات الشحن</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تحديد طرق الشحن وتكاليف التوصيل</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            {{-- Assuming there is a shipping create route, if not, we keep the button for later --}}
            {{-- <a href="#" class="btn-salla d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> إضافة خيار شحن جديد
            </a> --}}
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
                        <th class="text-center">اسم الخيار</th>
                        <th class="text-center">السعر</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shippings as $shipping)
                        <tr>
                            <td>
                                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $shipping->shipping_id }}" onclick="clearAll()">
                            </td>
                            <td class="text-center"><span class="text-white-50 small">#{{ $shipping->shipping_id }}</span></td>
                            <td class="text-center">
                                <span class="text-white fw-bold">{{ $shipping->name }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark border border-gold-soft text-gold px-3 py-2 rounded-pill small">
                                    {{ $shipping->price }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('shippings.edit', $shipping->shipping_id) }}" class="btn-salla-sm" title="تعديل">
                                        <i class="fas fa-edit text-gold"></i>
                                    </a>
                                    <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $shipping->shipping_id }}" data-bs-toggle="modal" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteModal{{ $shipping->shipping_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content salla-card border-danger">
                                    <div class="modal-body p-4 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                        </div>
                                        <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                        <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف خيار الشحن <strong class="text-white">{{ $shipping->name }}</strong>؟</p>
                                        <div class="d-flex gap-3 justify-content-center">
                                            <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                            <form action="{{ route('shippings.destroy', $shipping->shipping_id) }}" method="post">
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
