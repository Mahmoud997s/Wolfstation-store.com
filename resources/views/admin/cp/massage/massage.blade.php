@extends('layouts.admin')

@section('title')
    الرسائل الواردة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-envelope me-3 text-gold"></i>
            <span>الرسائل الواردة</span>
        </h4>
    </div>

    <div class="salla-card p-0">
        <div class="salla-table-wrap m-4">
            <table id="dataTable" class="salla-table text-center">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-start">الرسالة</th>
                        <th class="text-center">الاسم</th>
                        <th class="text-center">الايميل</th>
                        <th class="text-center">الرقم</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($massages->count() > 0)
                        @foreach ($massages as $massage)
                            <tr>
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $massage->massage_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $massage->massage_id }}</span></td>
                                <td class="text-start">
                                    <div class="text-white-50 small" style="max-width: 400px; white-space: normal;">
                                        {{ $massage->massage }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="text-white fw-medium">{{ $massage->name }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-gold small">{{ $massage->email }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-white-50 small" dir="ltr">{{ $massage->phone }}</span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-comment-slash fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد رسائل حالياً</h5>
                                    <p class="text-muted small">سيتم عرض الرسائل الجديدة هنا بمجرد وصولها</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
