@extends('layouts.admin')

@section('title')
    طلبات الترقية
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-arrow-circle-up me-3 text-gold"></i>
            <span>طلبات ترقية الخطط</span>
        </h4>
        <div class="d-flex gap-2">
            {{-- No specific add button here based on the original --}}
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
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">المستخدم</th>
                        <th class="text-center">الخطة المطلوبة</th>
                        <th class="text-center">النوع</th>
                        <th class="text-center">الفترة</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($promotions->count() > 0)
                        @foreach ($promotions as $promotion)
                            <tr>
                                <td class="text-center"><span class="text-white-50 small">#{{ $promotion->promotion_id }}</span></td>
                                <td class="text-center">
                                    <div class="text-white fw-medium">{{ $promotion->user->name ?? 'مستخدم محذوف' }}</div>
                                    <div class="text-white-50 small">{{ $promotion->user->phone ?? '-' }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="text-gold fw-bold">{{ $promotion->plan->title ?? 'خطة محذوفة' }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($promotion->pay == 1)
                                        <span class="text-success small fw-bold"><i class="fas fa-gift me-1"></i> مجاني</span>
                                    @else
                                        <span class="text-gold-soft small fw-bold"><i class="fas fa-credit-card me-1"></i> مدفوع</span>
                                    @endif
                                </td>
                                <td class="text-center text-white-50 small">
                                    <div>بدء: {{ $promotion->start ?? '-' }}</div>
                                    <div>انتهاء: {{ $promotion->end ?? '-' }}</div>
                                </td>
                                <td class="text-center" id="shoo{{ $promotion->promotion_id }}">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        <label class="salla-switch" title="{{ $promotion->shoo ? 'إلغاء التفعيل' : 'تفعيل الطلب' }}">
                                            <input type="checkbox" class="status-toggle" 
                                                {{ $promotion->shoo ? 'checked' : '' }}
                                                onchange="{{ $promotion->shoo ? 'noshoo'.$promotion->promotion_id.'()' : 'shoo'.$promotion->promotion_id.'()' }}">
                                            <span class="salla-slider"></span>
                                        </label>
                                        <span class="small {{ $promotion->shoo ? 'text-success' : 'text-white-50' }}">
                                            {{ $promotion->shoo ? 'مفعل' : 'قيد الانتظار' }}
                                        </span>
                                    </div>
                                    <script>
                                        function shoo{{ $promotion->promotion_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $promotion->promotion_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('promotions.visible', $promotion->promotion_id) }}");
                                            xhttp.send();
                                        }
                                        function noshoo{{ $promotion->promotion_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $promotion->promotion_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('promotions.hidden', $promotion->promotion_id) }}");
                                            xhttp.send();
                                        }
                                    </script>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('promotions.active', ['promotion_id' => $promotion->promotion_id, 'plan_id' => $promotion->plan_id, 'user_id' => $promotion->user_id]) }}" 
                                           class="btn-salla-sm text-success" title="تطبيق الخطة على المستخدم">
                                            <i class="fas fa-check-double"></i>
                                        </a>
                                        <a href="{{ route('promotions.edit', $promotion->promotion_id) }}" class="btn-salla-sm" title="تعديل البيانات">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $promotion->promotion_id }}" data-bs-toggle="modal" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $promotion->promotion_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-danger">
                                        <div class="modal-body p-4 text-center">
                                            <div class="mx-auto mb-3">
                                                <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                            </div>
                                            <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                            <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف طلب الترقية للمستخدم <strong class="text-white">{{ $promotion->user->name ?? 'مستخدم محذوف' }}</strong>؟</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('promotions.destroy', $promotion->promotion_id) }}" method="post">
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
                                    <i class="fas fa-arrow-circle-up fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد طلبات ترقية حالياً</h5>
                                    <p class="text-muted small">طلبات الترقية من المستخدمين ستظهر هنا</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-4">
            @include('admin.shared.pagination', ['items' => $promotions])
        </div>
    </div>
@endsection

