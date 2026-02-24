@extends('layouts.admin')
@section('title')
    معالجة الطلب
@endsection
@section('head')
    <style>
        .glass-card {
            background-color: #1a1a20;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(170, 131, 24, 0.1);
            margin-bottom: 25px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            box-shadow: 0 8px 30px rgba(170, 131, 24, 0.1);
            transform: translateY(-2px);
            border-color: rgba(170, 131, 24, 0.3);
        }
        .card-header-gold {
            background: rgba(170, 131, 24, 0.05);
            color: #d4af37;
            padding: 15px 20px;
            font-weight: bold;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(170, 131, 24, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .detail-row {
            padding: 12px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #aaa;
            font-weight: 600;
        }
        .detail-value {
            color: #fff;
            font-weight: bold;
            text-align: left;
        }
        .form-select-custom {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-weight: 600;
        }
        .form-select-custom:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 0.25rem rgba(170, 131, 24, 0.1);
            outline: none;
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .form-select-custom option {
            background-color: #222222;
            color: #ffffff;
        }
        .btn-gold {
            background: linear-gradient(135deg, #d4af37, #aa8318);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
            width: 100%;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #aa8318, #d4af37);
            color: white;
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }
        .order-table th {
            background: rgba(170, 131, 24, 0.05);
            color: #d4af37;
            border-bottom: 1px solid rgba(170, 131, 24, 0.2);
            padding: 15px;
            border-top: none;
        }
        .order-table td {
            vertical-align: middle;
            padding: 15px;
            color: #fff;
            border-color: rgba(255, 255, 255, 0.05);
        }
        .order-table tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
            color: #fff;
        }
        .table-custom-border {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .table-custom-border td, .table-custom-border th {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .inner-table-bg {
            background-color: rgba(0, 0, 0, 0.2) !important;
        }
        .inner-table-header {
            background-color: rgba(170, 131, 24, 0.05) !important;
            color: #d4af37 !important;
        }
        .dark-input {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
        }
        .dark-input:focus {
            border-color: #d4af37 !important;
            box-shadow: 0 0 0 0.25rem rgba(170, 131, 24, 0.1) !important;
        }
        .editable-cell {
            cursor: pointer;
            transition: all 0.2s;
            border-radius: 4px;
            padding: 4px 8px !important;
        }
        .editable-cell:hover {
            background-color: rgba(212, 175, 55, 0.1) !important;
            outline: 1px dashed rgba(212, 175, 55, 0.5);
        }
        .table-input {
            background: transparent;
            border: none;
            color: #fff;
            width: 100%;
            padding: 5px;
            border-radius: 4px;
            transition: all 0.2s;
            text-align: center;
        }
        .table-input:hover {
            background: rgba(212, 175, 55, 0.05);
        }
        .table-input:focus {
            background: rgba(255, 255, 255, 0.05);
            outline: 1px solid #d4af37;
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.2);
        }
    </style>
@endsection
@section('app')
    <div class="container-fluid px-4 py-4" dir="rtl">
        @foreach ($orders as $order)
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="color: #fff; font-weight: bold;">
                    <i class="fa-solid fa-file-invoice" style="color: #d4af37;"></i> معالجة الطلب: <span dir="ltr" style="color: #d4af37;">{{ $order->order_number ?? '#' . $order->order_id }}</span>
                </h2>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary rounded-pill px-4"><i class="fa-solid fa-arrow-left"></i> عودة للطلبات</a>
            </div>

            <form action="{{ route('orders.update', $order->order_id) }}" method="post" enctype="multipart/form-data">
            <div class="row">

                <!-- معالجة الحالة وتحديث الطلب -->
                <div class="col-lg-8 order-lg-1 order-2">
                    <div class="glass-card" style="border-right: 5px solid #d4af37;">
                        <div class="card-header-gold border-bottom-0" style="border-right: 3px solid #d4af37;">
                            <i class="fa-solid fa-sliders text-warning"></i> لوحة التحكم في حالة الطلب
                        </div>
                        <div class="card-body p-4 text-end">
                                @csrf
                                @method('PUT')
                                
                                <div class="row mb-4">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label class="form-label fw-bold text-white-50 mb-2"><i class="fa-solid fa-signal"></i> تحديث مرحلة الطلب:</label>
                                        <select class="form-select form-select-custom text-end" name="track" id="trackSelect">
                                            <option value="" disabled>-- اختر مرحلة المعالجة --</option>
                                            <option value="1" style="color: #ffc107; font-weight: bold;" {{ $order->track == 1 ? 'selected' : '' }}>🟠 قيد المراجعة (تم الاستلام)</option>
                                            <option value="2" style="color: #0dcaf0; font-weight: bold;" {{ $order->track == 2 ? 'selected' : '' }}>🔵 جاري التحقق من الدفع</option>
                                            <option value="3" style="color: #0d6efd; font-weight: bold;" {{ $order->track == 3 ? 'selected' : '' }}>🔵 جاري التجهيز والتنفيذ</option>
                                            <option value="4" style="color: #198754; font-weight: bold;" {{ $order->track == 4 ? 'selected' : '' }}>🟢 مكتمل (تم التنفيذ/الإرسال)</option>
                                            <option value="5" style="color: #dc3545; font-weight: bold;" {{ $order->track == 5 ? 'selected' : '' }}>🔴 تم رفض طلبك</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-white-50 mb-2"><i class="fa-solid fa-link"></i> رابط أو إثبات (Iframe / URL):</label>
                                        <input type="text" class="form-control dark-input px-3 py-2 text-start" dir="ltr" style="border-radius: 8px;" name="iframe" placeholder="Paste URL here..." value="{{ $order->iframe }}">
                                        <small class="text-white-50 mt-1 d-block text-end">سيظهر للعميل كإثبات أو رابط تتبع.</small>
                                    </div>
                                    <div class="col-12 mt-3" id="rejectReasonContainer" style="{{ $order->track == 5 ? 'display: block;' : 'display: none;' }}">
                                        <label class="form-label fw-bold text-danger mb-2"><i class="fa-solid fa-triangle-exclamation"></i> سبب الرفض (يظهر للعميل):</label>
                                        <textarea class="form-control dark-input p-3" name="reject_reason" rows="3" placeholder="اكتب سبب الرفض الواضح للعميل هنا...">{{ $order->reject_reason }}</textarea>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label fw-bold text-white-50 mb-2"><i class="fa-solid fa-note-sticky"></i> ملاحظات عامّة للطلب (تظهر في الفاتورة):</label>
                                        <textarea class="form-control dark-input p-3" name="order_text_msg" rows="3" placeholder="اكتب أي ملاحظات إضافية للعميل هنا...">{{ $order->text_msg }}</textarea>
                                    </div>
                                </div>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const trackSelect = document.getElementById('trackSelect');
                                        const reasonContainer = document.getElementById('rejectReasonContainer');
                                        if(trackSelect && reasonContainer) {
                                            trackSelect.addEventListener('change', function() {
                                                if (this.value == '5') {
                                                    reasonContainer.style.display = 'block';
                                                } else {
                                                    reasonContainer.style.display = 'none';
                                                }
                                            });
                                        }
                                    });
                                </script>

                                
                                <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 border-top pt-4">
                                    <div class="mb-2 mb-md-0">
                                        <a href="{{ route('alfatoora', $order->order_id) }}" target="_blank" class="btn btn-dark w-auto px-4"><i class="fa-solid fa-file-invoice-dollar me-2"></i> عرض وطباعة الفاتورة</a>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-gold w-auto px-5"><i class="fa-solid fa-floppy-disk me-2"></i> حفظ كافّة التحديثات</button>
                                    </div>
                                </div>
                        </div>
                    </div>

                    <!-- Payment Proof Card (Glass) -->
                    <div class="glass-card" style="border-right: 5px solid #28a745;">
                        <div class="card-header-gold border-bottom-0" style="border-right: 3px solid #28a745;">
                            <i class="fa-solid fa-receipt text-success"></i> إثبات الدفع (التحويل البنكي/المحفظة)
                        </div>
                        <div class="card-body p-4 text-center">
                            @if(!empty($order->img_pay))
                                <div class="mb-3" style="border: 2px dashed rgba(212, 175, 55, 0.2); border-radius: 15px; padding: 15px; background: rgba(0,0,0,0.2);">
                                    <h6 class="text-white-50 mb-3" style="font-size: 13px;"><i class="fa-solid fa-image me-1"></i> صورة إيصال الدفع المرفقة:</h6>
                                    <div class="position-relative overflow-hidden rounded shadow-lg mx-auto" style="max-width: 400px; transition: all 0.3s ease;">
                                        <img src="{{ asset('imgs/posts/' . $order->img_pay) }}" alt="Payment Proof" class="img-fluid rounded" style="max-height: 350px; cursor: pointer;" onclick="window.open(this.src, '_blank')">
                                    </div>
                                    <div class="mt-4 d-flex justify-content-center gap-2">
                                        <a href="{{ asset('imgs/posts/' . $order->img_pay) }}" download class="btn btn-gold btn-sm w-auto px-4"><i class="fa-solid fa-download me-1"></i> تحميل الإثبات</a>
                                        <a href="{{ asset('imgs/posts/' . $order->img_pay) }}" target="_blank" class="btn btn-outline-light btn-sm w-auto px-4"><i class="fa-solid fa-expand me-1"></i> تكبير الصورة</a>
                                    </div>
                                </div>
                            @else
                                <div class="py-4 py-md-5" style="border: 2px dashed rgba(255, 255, 255, 0.05); border-radius: 15px; background: rgba(255, 255, 255, 0.02);">
                                    <i class="fa-solid fa-file-circle-exclamation fs-1 text-white-50 mb-3 d-block"></i>
                                    <h5 class="text-white-50">لم يتم إرفاق إثبات دفع لهذا الطلب</h5>
                                    <p class="text-muted small">هذا الطلب قد يكون دفعاً عند الاستلام أو لم يقم العميل برفع الإيصال بعد.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- تفاصيل العميل -->
                <div class="col-lg-4 order-lg-2 order-1 mb-4 mb-lg-0">
                    <div class="glass-card">
                        <div class="card-header-gold">
                            <i class="fa-solid fa-user-circle"></i> بيانات العميل
                        </div>
                        <div class="card-body p-0 text-end">
                            <div class="detail-row">
                                <span class="detail-label">الاسم:</span>
                                <span class="detail-value">{{ $order->name }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">الهاتف:</span>
                                <span class="detail-value" dir="ltr">{{ $order->phone }}</span>
                            </div>
                            <div class="detail-row" style="word-break: break-all;">
                                <span class="detail-label">البريد:</span>
                                <span class="detail-value text-start w-100 ps-3">{{ $order->email }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card mt-4">
                        <div class="card-header-gold">
                            <i class="fa-solid fa-money-check"></i> تفاصيل الدفع
                        </div>
                        <div class="card-body p-0 text-end">
                            <div class="detail-row">
                                <span class="detail-label">وسيلة الدفع:</span>
                                <span class="detail-value text-primary">{{ $order->payment }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">الإجمالي النهائي:</span>
                                <span class="detail-value text-success fs-5" dir="ltr">{{ number_format($order->total_amount, 2) }} {{ session('currencie_name', 'USD') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- قائمة المشتريات (تأخذ عرض الشاشة بالكامل) -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="glass-card">
                        <div class="card-header-gold">
                            <i class="fa-solid fa-box-open"></i> محتويات الطلب (المنتجات)
                        </div>
                        <div class="card-body p-0 table-responsive text-end">
                            <style>
                                .new-order-table {
                                    width: 100%;
                                    border-collapse: collapse;
                                    background-color: #0c0c0c;
                                    color: #fff;
                                    font-size: 14px;
                                }
                                .new-order-table th, .new-order-table td {
                                    border: 1px solid rgba(212, 175, 55, 0.3);
                                    padding: 12px 15px;
                                    vertical-align: middle;
                                }
                                .new-order-table th {
                                    background: rgba(212, 175, 55, 0.1);
                                    color: #d4af37;
                                    font-weight: bold;
                                    text-align: center;
                                }
                                .category-cell {
                                    background: rgba(255, 255, 255, 0.02);
                                    font-weight: bold;
                                    color: #aaaaaa;
                                }
                                .price-tag {
                                    color: #28a745;
                                    font-weight: bold;
                                    white-space: nowrap;
                                }
                                .main-product-name {
                                    font-size: 16px;
                                    font-weight: bold;
                                    color: #fff;
                                }
                                .upload-all-cell {
                                    background: rgba(170, 131, 24, 0.03);
                                }
                                .btn-gold {
                                    background-color: #d4af37;
                                    color: #000;
                                    font-weight: bold;
                                }
                                .btn-gold:hover {
                                    background-color: #b5952f;
                                    color: #000;
                                }
                            </style>
                            <table class="new-order-table">
                                <thead>
                                    <tr>
                                        <th style="width: 15%;">نوع المنتج</th>
                                        <th style="width: 10%;">الخيارات</th>
                                        <th style="width: 15%;">الخيارات المختارة</th>
                                        <th style="width: 15%;">معلومات المنتج</th>
                                        <th style="width: 10%;">الملاحظات</th>
                                        <th style="width: 15%;">السعر</th>
                                        <th style="width: 20%;">ارفع الملف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order_cons as $item)
                                        @php
                                            $options = is_string($item->options_json) ? json_decode($item->options_json, true) : $item->options_json;
                                            $rowCount = 0;
                                            $flatOptions = [];
                                            
                                            if (is_array($options)) {
                                                foreach ($options as $label => $val) {
                                                    if (is_array($val)) {
                                                        if (isset($val['name'])) {
                                                            $flatOptions[] = ['label' => $label, 'val' => $val, 'is_multi' => false, 'index' => null];
                                                            $rowCount++;
                                                        } else {
                                                            foreach ($val as $idx => $sub) {
                                                                $flatOptions[] = ['label' => $label, 'val' => $sub, 'is_multi' => true, 'index' => $idx, 'count' => count($val)];
                                                                $rowCount++;
                                                            }
                                                        }
                                                    } else {
                                                        $flatOptions[] = ['label' => $label, 'val' => $val, 'is_multi' => false, 'index' => null];
                                                        $rowCount++;
                                                    }
                                                }
                                            }
                                            
                                            // Fallback if no options
                                            if ($rowCount == 0) {
                                                $rowCount = 1;
                                            }
                                            
                                            $firstRow = true;
                                            $labelsHandled = [];
                                        @endphp

                                        @if(empty($flatOptions))
                                            {{-- Row for item with no options --}}
                                            <tr>
                                                <td class="main-product-name text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        <input type="text" name="item_updates[{{ $item->order_con_id }}][title_post]" value="{{ $item->title_post }}" class="table-input fw-bold">
                                                        <button type="button" class="btn btn-sm btn-outline-warning border-0 p-1 edit-item-btn" 
                                                                data-id="{{ $item->order_con_id }}" 
                                                                data-title="{{ $item->title_post }}"
                                                                data-anser="{{ $item->anser }}"
                                                                data-notes="{{ $item->text_msg }}"
                                                                data-cost="{{ $item->cost }}">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </button>
                                                    </div>
                                                    <div class="mt-3 upload-all-cell p-2 border rounded">
                                                        <small class="text-white-50 d-block mb-1">المنتج الأساسي (Upload all):</small>
                                                        <input type="file" class="form-control dark-input form-control-sm" name="delivery_files[{{ $item->order_con_id }}][main]" accept=".pdf,.jpg,.jpeg,.png,.zip,.rar">
                                                        @if($item->delivery_file)
                                                            <a href="{{ asset('storage/' . $item->delivery_file) }}" target="_blank" class="btn btn-sm btn-gold py-0 px-2 mt-1 w-100" style="font-size: 11px;"><i class="fa-solid fa-download"></i> تحميل المنتج الرئيسي</a>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-muted text-center">-</td>
                                                <td class="text-center">
                                                    <input type="text" name="item_updates[{{ $item->order_con_id }}][anser_simple]" value="{{ $item->anser ?? '-' }}" class="table-input">
                                                </td>
                                                <td class="text-center">
                                                    <textarea name="item_updates[{{ $item->order_con_id }}][text_msg]" class="table-input" rows="1" style="font-size: 11px;">{{ $item->text_msg }}</textarea>
                                                </td>
                                                <td class="text-center">-</td>
                                                <td class="text-center">
                                                     <div class="d-flex align-items-center justify-content-center">
                                                         <input type="number" step="0.01" name="item_updates[{{ $item->order_con_id }}][cost]" value="{{ number_format($item->cost, 2, '.', '') }}" class="table-input price-tag" style="width: 80px;">
                                                         <small class="text-success ms-1">{{ session('currencie_name', 'USD') }}</small>
                                                     </div>
                                                </td>
                                                <td class="text-center text-muted">استخدم رابط الرفع الرئيسي</td>
                                            </tr>
                                        @else
                                            @foreach($flatOptions as $index => $opt)
                                                <tr>
                                                    @if($firstRow)
                                                        <td rowspan="{{ $rowCount }}" class="main-product-name text-center">
                                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                                <input type="text" name="item_updates[{{ $item->order_con_id }}][title_post]" value="{{ $item->title_post }}" class="table-input fw-bold">
                                                                <button type="button" class="btn btn-sm btn-outline-warning border-0 p-1 edit-item-btn" 
                                                                        data-id="{{ $item->order_con_id }}" 
                                                                        data-title="{{ $item->title_post }}"
                                                                        data-anser="{{ $item->anser }}"
                                                                        data-notes="{{ $item->text_msg }}"
                                                                        data-cost="{{ $item->cost }}">
                                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                                </button>
                                                            </div>
                                                            <div class="mt-3 upload-all-cell p-2 border rounded">
                                                                <small class="text-white-50 d-block mb-1">المنتج الأساسي (Upload all):</small>
                                                                <input type="file" class="form-control dark-input form-control-sm" name="delivery_files[{{ $item->order_con_id }}][main]" accept=".pdf,.jpg,.jpeg,.png,.zip,.rar">
                                                                @if($item->delivery_file)
                                                                    <a href="{{ asset('storage/' . $item->delivery_file) }}" target="_blank" class="btn btn-sm btn-gold py-0 px-2 mt-1 w-100" style="font-size: 11px;"><i class="fa-solid fa-download"></i> تحميل المنتج الرئيسي</a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        @php $firstRow = false; @endphp
                                                    @endif

                                                    {{-- Category Column --}}
                                                    @if(!in_array($opt['label'], $labelsHandled))
                                                        <td class="category-cell text-center" @if($opt['is_multi']) rowspan="{{ $opt['count'] }}" @endif>
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][label]" value="{{ $opt['label'] }}" class="table-input" style="font-weight: bold; color: #aaa;">
                                                        </td>
                                                        @php $labelsHandled[] = $opt['label']; @endphp
                                                    @endif

                                                    {{-- Selected Value --}}
                                                    <td class="text-center">
                                                        @if($opt['is_multi'])
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][values][{{ $opt['index'] }}][name]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['name'] ?? '') : $opt['val'] }}" class="table-input">
                                                        @else
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][name]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['name'] ?? '') : $opt['val'] }}" class="table-input">
                                                        @endif
                                                    </td>

                                                    {{-- Product Info (Anser) --}}
                                                    <td class="text-center">
                                                        @if($opt['is_multi'])
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][values][{{ $opt['index'] }}][anser]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['anser'] ?? '') : '' }}" class="table-input text-info">
                                                        @else
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][anser]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['anser'] ?? '') : '' }}" class="table-input text-info">
                                                        @endif
                                                    </td>

                                                     {{-- Notes --}}
                                                     <td class="text-center text-info">
                                                        @if($opt['is_multi'])
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][values][{{ $opt['index'] }}][note]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['note'] ?? '') : '' }}" class="table-input" placeholder="ملاحظة...">
                                                        @else
                                                            <input type="text" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][note]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['note'] ?? '') : '' }}" class="table-input" placeholder="ملاحظة...">
                                                        @endif
                                                     </td>

                                                    {{-- Price (Option price) --}}
                                                    <td class="text-center">
                                                        @if($opt['is_multi'])
                                                            <input type="number" step="0.01" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][values][{{ $opt['index'] }}][price]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['price'] ?? 0) : 0 }}" class="table-input" style="width: 60px; color: #28a745;">
                                                        @else
                                                            <input type="number" step="0.01" name="item_updates[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][price]" 
                                                                   value="{{ is_array($opt['val']) ? ($opt['val']['price'] ?? 0) : 0 }}" class="table-input" style="width: 60px; color: #28a745;">
                                                        @endif
                                                    </td>

                                                    {{-- Upload File --}}
                                                    <td class="text-center">
                                                        @if($opt['is_multi'])
                                                            <input type="file" class="form-control dark-input form-control-sm mb-1" name="delivery_files[{{ $item->order_con_id }}][options][{{ $opt['label'] }}][{{ $opt['index'] }}]" accept=".pdf,.jpg,.jpeg,.png,.zip,.rar">
                                                            @if(is_array($opt['val']) && isset($opt['val']['delivery_file']))
                                                                <a href="{{ asset('storage/' . $opt['val']['delivery_file']) }}" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size: 11px;"><i class="fa-solid fa-download"></i> الملف</a>
                                                            @endif
                                                        @else
                                                            <input type="file" class="form-control dark-input form-control-sm mb-1" name="delivery_files[{{ $item->order_con_id }}][options][{{ $opt['label'] }}]" accept=".pdf,.jpg,.jpeg,.png,.zip,.rar">
                                                            @if(is_array($opt['val']) && isset($opt['val']['delivery_file']))
                                                                <a href="{{ asset('storage/' . $opt['val']['delivery_file']) }}" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size: 11px;"><i class="fa-solid fa-download"></i> الملف</a>
                                                            @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr style="background: rgba(212, 175, 55, 0.05);">
                                        <th colspan="3" class="text-start" style="color: #d4af37;">الإجمالي النهائي</th>
                                        <th colspan="3"></th>
                                        <th colspan="1" class="text-success fs-5 text-end" dir="ltr" style="color: #28a745 !important;"><span id="footer-total">{{ number_format($order->total_amount, 2) }}</span> {{ session('currencie_name', 'USD') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        @endforeach
    </div>

    <!-- Edit Item Modal -->
    <div class="modal fade" id="editItemModal" tabindex="-1" aria-labelledby="editItemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #1a1a20; border: 1px solid rgba(170, 131, 24, 0.3); border-radius: 12px;">
                <div class="modal-header border-bottom-0" style="background: rgba(170, 131, 24, 0.05);">
                    <h5 class="modal-title text-gold" id="editItemModalLabel"><i class="fa-solid fa-pen-to-square me-2"></i> تعديل عنصر الطلب</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editItemForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-white-50">اسم المنتج / القسم:</label>
                            <input type="text" name="title_post" id="edit_title_post" class="form-control dark-input" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">الخيارات المختارة (الملخص):</label>
                            <input type="text" name="anser" id="edit_anser" class="form-control dark-input">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">المعلومات / الملاحظات:</label>
                            <textarea name="text_msg" id="edit_text_msg" class="form-control dark-input" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">السعر (الوحدة):</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="cost" id="edit_cost" class="form-control dark-input text-start" dir="ltr" required>
                                <span class="input-group-text dark-input border-start-0 text-gold">{{ session('currencie_name', 'USD') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 d-flex justify-content-between p-4 pt-0">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-gold px-5 w-auto">حفظ التغييرات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-item-btn');
            const editModal = new bootstrap.Modal(document.getElementById('editItemModal'));
            const editForm = document.getElementById('editItemForm');
            
            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const title = this.getAttribute('data-title');
                    const anser = this.getAttribute('data-anser');
                    const notes = this.getAttribute('data-notes');
                    const cost = this.getAttribute('data-cost');
                    
                    document.getElementById('edit_title_post').value = title;
                    document.getElementById('edit_anser').value = anser;
                    document.getElementById('edit_text_msg').value = notes || '';
                    document.getElementById('edit_cost').value = cost;
                    
                    editForm.action = "{{ url('admin/order_con/update') }}/" + id;
                    editModal.show();
                });
            });
        });
    </script>
@endsection
