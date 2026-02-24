@extends('layouts.admin')
@section('title')
    تفاصيل الطلب #{{ $order_cons->first()->order_id ?? '' }}
@endsection

@section('app')
    <!-- Page Header -->
    <div class="card shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold">
                <div class="d-inline-flex border justify-content-center align-items-center rounded-circle me-2" style="width: 35px; height: 35px;">
                    <i class="fas fa-file-invoice-dollar fs-6 text-primary"></i>
                </div>
                تفاصيل الطلب والمنتجات #{{ $order_cons->first()->order_id ?? '' }}
            </h4>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 8px;">
                <i class="fas fa-arrow-right ms-2 scaleX-n1-rtl"></i> العودة للقائمة
            </a>
        </div>
    </div>

    @php 
        $currentOrder = $orders->first();
        $firstCon = $order_cons->first();
        
        // Grouping logic
        $grouped = $order_cons->groupBy(function($item) {
            return $item->post && $item->post->category ? $item->post->category->name : 'منتجات عامة / غير مصنف';
        });
    @endphp

        {{-- Customer Info Header --}}
        <div class="form-section mb-4">
            <h5 class="section-title"><div class="section-icon"><i class="fas fa-user-circle"></i></div> معلومات العميل والطلب</h5>
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="text-muted small mb-1">رقم الطلب</div>
                    <div class="fs-5 fw-bold text-primary">{{ $currentOrder->order_number ?? '#' . ($currentOrder->order_id ?? '') }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small mb-1">اسم العميل</div>
                    <div class="fs-5 fw-bold">{{ $currentOrder->name ?? $firstCon->name ?? 'غير متوفر' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small mb-1">رقم الهاتف</div>
                    <div class="fs-5 fw-bold" dir="ltr">{{ $currentOrder->phone ?? $firstCon->phone ?? 'غير متوفر' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small mb-1">إثبات الدفع</div>
                    @if($currentOrder && $currentOrder->img_pay)
                        <a href="{{ asset('imgs/posts/' . $currentOrder->img_pay) }}" target="_blank" class="d-inline-block">
                            <img src="{{ asset('imgs/posts/' . $currentOrder->img_pay) }}" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid var(--admin-gold, #d4af37); border-radius: 8px;" alt="Payment Proof" data-bs-toggle="tooltip" title="إظهار تفاصيل الإيصال">
                        </a>
                    @else
                        <div class="badge bg-danger mt-1 px-3 py-2">لا يوجد إثبات</div>
                    @endif
                </div>
                <div class="col-md-12">
                    <hr class="border-secondary opacity-25 my-1">
                    <div class="row text-center g-3 pt-2">
                        <div class="col-md-4">
                            <div class="text-muted small mb-1">البريد الإلكتروني</div>
                            <div class="fs-5 fw-bold">{{ $currentOrder->email ?? $firstCon->email ?? 'غير متوفر' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small mb-1">طريقة الدفع</div>
                            <div class="fs-5 fw-bold"><span class="badge bg-info text-dark px-3 mt-1">{{ $currentOrder->payment ?? $firstCon->payment ?? 'غير محدد' }}</span></div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small mb-1">تاريخ الطلب</div>
                            <div class="fs-5 fw-bold">{{ $currentOrder ? $currentOrder->created_at->format('Y-m-d h:i A') : ($firstCon ? $firstCon->created_at->format('Y-m-d h:i A') : '-') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Iterating over Categories --}}
        @forelse($grouped as $categoryName => $items)
            <div class="form-section mb-4 p-0" style="overflow: hidden;">
                <h5 class="section-title m-0 p-3 bg-dark bg-opacity-50 border-bottom border-warning border-opacity-25">
                    <div class="section-icon"><i class="fas fa-folder-open"></i></div> {{ $categoryName }}
                </h5>
                <div class="table-responsive m-0">
                    <table class="table table-hover table-bordered text-center m-0 align-middle">
                        <thead style="background: rgba(255, 215, 0, 0.05);">
                            <tr>
                                <th class="text-white py-3">ملاحظات</th>
                                <th class="text-white py-3">معلومات المنتج</th>
                                <th class="text-white py-3">نوع المنتج</th>
                                <th class="text-white py-3" style="min-width: 100px;">السعر</th>
                                <th class="text-white py-3" style="min-width: 250px;">تسليم وتسجيل المُرفق</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $order_con)
                                <tr>
                                    <form action="{{ route('admin.order_con.update', $order_con->order_con_id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        
                                        <!-- Col 1: Notes -->
                                        <td class="p-3">
                                            <textarea name="text_msg" class="form-control" rows="3" placeholder="ملاحظات إضافية للعميل...">{{ $order_con->text_msg }}</textarea>
                                        </td>

                                        <!-- Col 2: Product Info -->
                                        <td class="p-3">
                                            @php
                                                $infoVal = $order_con->anser;
                                                if(empty($infoVal) && !empty($order_con->options_json)) {
                                                    $opts = is_string($order_con->options_json) ? json_decode($order_con->options_json, true) : $order_con->options_json;
                                                    if(is_array($opts)) {
                                                        $infoVal = implode("\n", array_map(function($k, $v) { return "$k: " . (is_array($v) ? implode(', ', $v) : $v); }, array_keys($opts), $opts));
                                                    }
                                                }
                                            @endphp
                                            <textarea name="anser" class="form-control" rows="3">{{ $infoVal }}</textarea>
                                        </td>

                                        <!-- Col 3: Product Type -->
                                        <td class="p-3">
                                            <input type="text" name="title_post" value="{{ $order_con->title_post }}" class="form-control text-center text-white" readonly>
                                        </td>

                                        <!-- Col 4: Price -->
                                        <td class="p-3">
                                            <input type="number" step="0.01" name="cost" value="{{ $order_con->cost }}" class="form-control text-center fw-bold text-primary mx-auto" style="max-width: 120px;">
                                        </td>

                                        <!-- Col 5: Action -->
                                        <td class="p-3 bg-dark bg-opacity-10 text-start">
                                            @if($order_con->delivery_file)
                                                <div class="mb-2 p-2 rounded d-flex justify-content-between align-items-center" style="background: rgba(40, 167, 69, 0.1); border: 1px solid rgba(40, 167, 69, 0.3);">
                                                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> تم رفع ملف للتسليم</span>
                                                    <a href="{{ asset('storage/' . $order_con->delivery_file) }}" target="_blank" class="btn btn-sm btn-outline-success border-0 px-2 m-0">
                                                        <i class="fas fa-download mx-1"></i> معاينة
                                                    </a>
                                                </div>
                                            @endif
                                            
                                            <label class="small text-muted mb-1"><i class="fas fa-upload me-1"></i> رفع أو تحديث ملف التسليم:</label>
                                            <input type="file" name="delivery_file" class="form-control form-control-sm mb-3">
                                            
                                            <button type="submit" class="btn-premium w-100 py-2">
                                                <i class="fas fa-save me-1"></i> حفظ وتحديث التعديلات
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="form-section text-center py-5">
                <i class="fas fa-exclamation-circle fa-3x mb-3 text-warning"></i>
                <h4 class="fw-bold">لا توجد منتجات مرتبطة بهذا الطلب حالياً.</h4>
                <p class="text-muted mx-auto" style="max-width: 400px;">إذا كان هذا طلباً جديداً، يرجى التأكد من انتقال المنتجات من السلة بنجاح ولا يوجد أي خطأ أثناء معالجة الطلب.</p>
            </div>
        @endforelse

    </div>
@endsection
