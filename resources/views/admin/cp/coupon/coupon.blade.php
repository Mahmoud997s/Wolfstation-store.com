@extends('layouts.admin')
@section('title')
    الكوبونات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-ticket-alt me-3 text-gold"></i>
            <span>إدارة الكوبونات</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('coupons.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة كوبون جديد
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
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">الكود</th>
                        <th class="text-center">القيمة</th>
                        <th class="text-center">تاريخ الانتهاء</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($coupons->count() > 0)
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $coupon->coupon_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $coupon->coupon_id }}</span></td>
                                <td class="text-center">
                                    <span class="text-white fw-bold">{{ $coupon->code }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-gold fw-medium">{{ $coupon->price ?? $coupon->cost }}</span>
                                </td>
                                <td class="text-center text-white-50 small">
                                    {{ $coupon->enddate ?? $coupon->end }}
                                </td>
                                <td class="text-center" id="shoo{{ $coupon->coupon_id }}">
                                    <label class="salla-switch" title="{{ $coupon->shoo ? 'مفعل' : 'مخفي' }}">
                                        <input type="checkbox" class="status-toggle" 
                                            {{ $coupon->shoo ? 'checked' : '' }}
                                            onchange="{{ $coupon->shoo ? 'noshoo'.$coupon->coupon_id.'()' : 'shoo'.$coupon->coupon_id.'()' }}">
                                        <span class="salla-slider"></span>
                                    </label>
                                    <script>
                                        function shoo{{ $coupon->coupon_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $coupon->coupon_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('coupons.visible', $coupon->coupon_id) }}");
                                            xhttp.send();
                                        }
                                        function noshoo{{ $coupon->coupon_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $coupon->coupon_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('coupons.hidden', $coupon->coupon_id) }}");
                                            xhttp.send();
                                        }
                                    </script>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button onclick="Preview{{ $coupon->coupon_id }}()" class="btn-salla-sm" title="معاينة">
                                            <i class="fas fa-eye text-gold"></i>
                                        </button>
                                        <a href="{{ route('coupons.edit', $coupon->coupon_id) }}" class="btn-salla-sm" title="تعديل">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $coupon->coupon_id }}" data-bs-toggle="modal" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Preview Logic (Simplified for redesign) --}}
                            <div class="Preview" id="Preview{{ $coupon->coupon_id }}">
                                <div class="content salla-card">
                                    <button class="close text-white" onclick="Close_Preview{{ $coupon->coupon_id }}()"><i class="fas fa-times"></i></button>
                                    <div class="form_add text-center py-4">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-ticket-alt fa-2x text-gold"></i>
                                        </div>
                                        <h5 class="text-white mb-2">تفاصيل الكوبون #{{ $coupon->coupon_id }}</h5>
                                        <div class="mb-4 text-gold fw-bold fs-5">{{ $coupon->code }}</div>
                                        <div class="text-white-50 small mb-2">تاريخ النشر : {{ $coupon->created_at }}</div>
                                        <div class="text-white-50 small">آخر تحديث : {{ $coupon->updated_at }}</div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function Preview{{ $coupon->coupon_id }}() {
                                    document.getElementById("Preview{{ $coupon->coupon_id }}").classList.add("Show_Preview");
                                }
                                function Close_Preview{{ $coupon->coupon_id }}() {
                                    document.getElementById("Preview{{ $coupon->coupon_id }}").classList.remove("Show_Preview");
                                }
                            </script>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $coupon->coupon_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-danger">
                                        <div class="modal-body p-4 text-center">
                                            <div class="mx-auto mb-3">
                                                <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                            </div>
                                            <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                            <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف الكوبون <strong class="text-white">{{ $coupon->code }}</strong>؟</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('coupons.destroy', $coupon->coupon_id) }}" method="post">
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
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-ticket-alt fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد كوبونات حالياً</h5>
                                    <p class="text-muted small">ابدأ بإنشاء أول عروض الخصم الخاصة بمتجرك</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-4">
            @include('admin.shared.pagination', ['items' => $coupons])
        </div>
    </div>
@endsection
