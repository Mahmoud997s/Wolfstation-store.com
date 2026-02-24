@extends('layouts.admin')

@section('title')
    إدارة المشرفين
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-user-tie me-3 text-gold"></i>
            <span>إدارة فريق العمل والمشرفين</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger">
                <i class="fas fa-trash-alt me-2"></i> مسح السجل
            </button>
            <a href="./Add.html" class="btn-salla" target="_blank">
                <i class="fas fa-plus me-2"></i> إضافة مشرف جديد
            </a>
        </div>
    </div>

    <div class="salla-card p-0">
        <div class="px-4 pt-4 pb-2">
            @include('admin.shared.searchBar')
        </div>

        <div class="salla-table-wrap mx-4 mb-4">
            <table id="dataTable" class="salla-table text-center">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="checkAll"></th>
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">المشرف</th>
                        <th class="text-center">بيانات الاتصال</th>
                        <th class="text-center" style="width: 100px;">الحالة</th>
                        <th class="text-center" style="width: 80px;">النشاط</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($admins) && $admins->count() > 0)
                        @foreach ($admins as $admin)
                            <tr>
                                <td>
                                    <input class="px-checkbox admin-checkbox" type="checkbox" value="{{ $admin->admin_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $admin->admin_id }}</span></td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div>
                                            <div class="text-white fw-medium mb-0">{{ $admin->admin_name }}</div>
                                            <div class="text-gold-soft small">مشرف النظام</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="small">
                                        <div class="text-white-50"><i class="fas fa-envelope me-1 text-gold-soft"></i> {{ $admin->email }}</div>
                                        <div class="text-white-50"><i class="fas fa-phone me-1 text-gold-soft"></i> {{ $admin->phone }}</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($admin->shoo == 1)
                                        <span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> مفعل</span>
                                    @else
                                        <span class="text-danger small fw-bold"><i class="fas fa-times-circle me-1"></i> غير مفعل</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($admin->onlin == 1)
                                        <div class="online-indicator d-inline-block" title="متصل الآن"><span class="blink"></span></div>
                                    @else
                                        <div class="ofline-indicator d-inline-block" title="غير متصل"><span class="ofline-blink"></span></div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn-salla-sm" onclick="Preview()" title="معاينة">
                                            <i class="fas fa-eye text-gold"></i>
                                        </button>
                                        <a href="{{ route('admins.edit', $admin->admin_id) }}" class="btn-salla-sm" title="تعديل">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <form action="{{ route('admins.destroy', $admin->admin_id) }}" method="post" class="d-inline">
                                            @method('DELETE')
                                            @csrf
                                            <button class="btn-salla-danger-sm" type="submit" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذا المشرف؟')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-user-shield fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا يوجد مشرفين متاحين</h5>
                                    <p class="text-muted small">سجل المشرفين الجدد سيظهر هنا</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

