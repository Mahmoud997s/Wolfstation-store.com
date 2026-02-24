@extends('layouts.home')

@section('content')
    <style>
        :root {
            --wolf-gold: #d4af37;
            --wolf-gold-hover: #b5952f;
            --wolf-dark: #050505; /* Deeper dark */
            --wolf-surface: #0f0f0f; /* Slightly lighter surface */
            --wolf-surface-lighter: #161616;
            --wolf-border: #222; /* More subtle border */
            --wolf-text-main: #f8f9fa;
            --wolf-text-muted: #888888;
            --success: #28a745;
        }

        /* Light Theme for Printing Variable Overrides */
        body.print-mode {
            --wolf-dark: #f8f9fa;
            --wolf-surface: #ffffff;
            --wolf-surface-lighter: #f1f3f5;
            --wolf-border: #dee2e6;
            --wolf-text-main: #212529;
            --wolf-text-muted: #6c757d;
            background-color: var(--wolf-dark);
        }

        @media print {
            body { 
                background-color: #ffffff !important;
                color: #000000 !important;
            }
            .invoice-card {
                border: 1px solid #ccc !important;
                box-shadow: none !important;
                background: #ffffff !important;
                padding: 20px !important;
            }
            .actions-bar, .help-link, #printToggleBtn {
                display: none !important;
            }
            .order-title {
                color: #000 !important;
            }
            .step-icon, .step-item.completed .step-icon {
                border-color: #000 !important;
                color: #000 !important;
                background: #fff !important;
            }
            .progress-line-active {
                background: #000 !important;
            }
            .invoice-details-dropdown {
                border-color: #ccc !important;
                background: #fff !important;
            }
            .invoice-details-dropdown summary, .invoice-total {
                color: #000 !important;
            }
            .custom-invoice-table {
                background-color: #fff !important;
                color: #000 !important;
            }
            .custom-invoice-table th, .custom-invoice-table td {
                border-color: #ccc !important;
                color: #000 !important;
            }
            .custom-invoice-table th {
                background-color: #f8f9fa !important;
            }
            h3 {
                color: #000 !important;
            }
            .copy-btn-container {
                display: none !important;
            }
            .status-card {
                background: #f8f9fa !important;
                border-color: #ccc !important;
            }
            .status-card h3, .status-card p {
                color: #000 !important;
            }
        }

        .invoice-container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
            min-height: 80vh;
        }

        .invoice-card {
            background: var(--wolf-surface);
            border: 1px solid var(--wolf-border);
            border-radius: 20px; /* More rounded */
            padding: 50px 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.6);
            text-align: center;
            position: relative;
        }

        /* Header Section */
        .order-header {
            margin-bottom: 50px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
            padding-bottom: 40px;
        }

        .order-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(40, 167, 69, 0.08);
            color: var(--success);
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            border: 1px solid rgba(40, 167, 69, 0.2);
            margin-bottom: 25px;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .order-title {
            font-family: 'Cairo', sans-serif;
            font-size: 42px;
            color: var(--wolf-text-main);
            margin: 0;
            font-weight: 800;
            line-height: 1.2;
        }

        .order-id {
            color: var(--wolf-text-muted);
            font-size: 15px;
            margin-top: 15px;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        /* Tracking Flow Implemented as Steps */
        .step-progress-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 60px auto;
            max-width: 800px;
        }

        /* Progress Line Background */
        .step-progress-bar::before {
            content: '';
            position: absolute;
            top: 27px;
            left: 60px;
            right: 60px;
            height: 2px;
            background: #222;
            z-index: 0;
        }

        /* Active Progress Line */
        .progress-line-active {
            position: absolute;
            top: 27px;
            right: 60px; /* Start from right for RTL */
            height: 2px;
            background: var(--wolf-gold);
            z-index: 0;
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .step-item {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 120px;
        }

        .step-icon {
            width: 54px;
            height: 54px;
            background: var(--wolf-surface);
            border: 2px solid #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 18px;
            color: #555;
            transition: all 0.4s ease;
        }

        .step-item.active .step-icon {
            border-color: var(--wolf-gold);
            color: var(--wolf-gold);
            background: rgba(212, 175, 55, 0.05);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.15);
        }

        .step-item.completed .step-icon {
             background: var(--wolf-gold);
             border-color: var(--wolf-gold);
             color: #000;
        }

        .step-label {
            font-size: 13px;
            color: var(--wolf-text-muted);
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .step-item.active .step-label {
            color: var(--wolf-gold);
        }

        /* Current Status Card - PREMIUM GLASSMORFISM */
        .status-card {
            background: rgba(15, 15, 15, 0.4);
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 24px;
            padding: 45px 30px;
            margin: 40px auto;
            max-width: 550px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .status-card:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 175, 55, 0.4);
            background: rgba(212, 175, 55, 0.03);
        }

        .status-icon-container {
            width: 80px;
            height: 80px;
            background: var(--wolf-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 32px;
            color: #000;
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
            position: relative;
        }

        .status-icon-container i {
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .status-card h3 {
            color: var(--wolf-text-main);
            margin-bottom: 8px;
            font-size: 22px;
            font-weight: 700;
        }

        .status-card p {
            color: var(--wolf-text-muted);
            font-size: 14.5px;
            margin: 0;
            line-height: 1.6;
        }

        /* Action Buttons */
        .actions-bar {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--wolf-gold), #b5952f);
            color: #000;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
            color: #000;
        }

        .btn-secondary {
            background: #e64a19;
            color: #fff;
            box-shadow: 0 4px 15px rgba(230, 74, 25, 0.2);
        }
        
        .btn-secondary:hover {
            background: #d84315;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(230, 74, 25, 0.3);
            color: #fff;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: var(--wolf-gold);
        }

        .btn-outline:hover {
            background: rgba(212, 175, 55, 0.08);
            border-color: var(--wolf-gold);
            transform: translateY(-2px);
        }

        /* Helper Links */
        .help-link {
            display: block;
            margin-top: 40px;
            color: var(--wolf-text-muted);
            font-size: 13px;
            text-decoration: none;
            transition: color 0.3s;
        }

        .help-link:hover {
            color: var(--wolf-gold);
            text-decoration: none;
        }

        /* Top Action Button Normalization */
        #printToggleBtn {
            font-family: 'Cairo', sans-serif;
            background: rgba(255, 255, 255, 0.03);
            border-color: #333;
        }

        /* STRICT MOBILE FIXES */
        @media (max-width: 768px) {
            .invoice-container {
                margin: 20px auto;
                padding: 0 10px;
            }
            .invoice-card {
                padding: 30px 15px;
                border-radius: 12px;
            }
            .order-title {
                font-size: 26px;
            }
            .action-btn {
                padding: 8px 16px;
                font-size: 13px;
                gap: 8px;
                width: 100%;
                justify-content: center;
                min-height: 44px;
            }
            .actions-bar {
                gap: 10px;
                margin-top: 30px;
            }
            .status-card {
                padding: 30px 20px;
                margin: 20px auto;
            }
            .invoice-info-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            /* Timeline Refinement */
            .step-progress-bar {
                margin: 40px auto;
                justify-content: space-between;
                gap: 0;
                padding-bottom: 0;
                overflow: visible;
            }
            .step-item {
                width: 25%;
                flex-shrink: 0;
            }
            .step-icon {
                width: 38px;
                height: 38px;
                font-size: 14px;
                margin-bottom: 10px;
            }
            .step-label {
                font-size: 10px;
                white-space: nowrap;
            }
            .step-progress-bar::before, .progress-line-active {
                display: block !important;
                top: 19px;
                left: 30px;
                right: 30px;
            }

            /* Table Coherent Block Refinement */
            .table-scroll-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border: 1px solid rgba(212, 175, 55, 0.3);
                border-radius: 8px;
                margin-top: 10px;
                background: rgba(0,0,0,0.2);
            }
            .new-invoice-table {
                min-width: 750px; /* Reduced slightly to feel more compact */
                font-size: 11px; /* Smaller font for mobile */
            }
            .new-invoice-table th, .new-invoice-table td {
                padding: 8px 10px; /* Tighter padding */
            }
            .main-product-name {
                font-size: 13px;
            }
        }
    </style>

    <div class="invoice-container">
        
        <div class="d-flex justify-content-end mb-3">
            <button id="printToggleBtn" onclick="togglePrintMode()" class="action-btn btn-outline" style="padding: 8px 15px; font-size: 14px;">
                <i class="fas fa-print"></i> <span>تفعيل وضع الطباعة الأبيض</span>
            </button>
        </div>

        <div class="invoice-card" id="invoiceCardArea">
            
            <!-- Header -->
            <div class="order-header">
                <div class="order-status-badge">
                    <i class="fas fa-check-circle"></i> تم تأكيد الطلب بنجاح
                </div>
                <h1 class="order-title">فاتورة الشراء</h1>
                <div class="order-id">رقم الطلب: {{ $order->order_number ?? '#' . $order->order_id }}</div>
            </div>

            <!-- Tracking Steps -->
            @php
                $currentStep = $order->track ?? 1;
            @endphp

            @if($currentStep == 5)
                <div class="status-card" style="border-color: #dc3545; background: rgba(220, 53, 69, 0.05); max-width: 600px; margin-top: 50px;">
                    <div style="font-size: 64px; margin-bottom: 20px; color: #dc3545;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h3 style="color: #dc3545; font-size: 26px; font-weight: 800; margin-bottom: 20px;">عذراً، تم رفض طلبك</h3>
                    
                    @if(!empty($order->reject_reason))
                    <div style="background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(220, 53, 69, 0.2); border-radius: 12px; padding: 20px; text-align: right; margin: 0 10px;">
                        <span style="color: #ff6b6b; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;"><i class="fa-solid fa-circle-info"></i> سبب الرفض:</span>
                        <p style="color: var(--wolf-text-main); font-size: 16px; margin: 12px 0 0 0; line-height: 1.7; font-weight: 500;">{!! nl2br(e($order->reject_reason)) !!}</p>
                    </div>
                    @else
                    <p style="color: var(--wolf-text-muted); font-size: 15px;">يرجى التواصل مع خدمة العملاء لمزيد من التفاصيل.</p>
                    @endif
                </div>
            @else
                @php
                    // Calculate width based on steps (3 intervals for 4 steps: 0%, 33%, 66%, 100%)
                    $progressWidth = ($currentStep - 1) * 33.33; 
                @endphp

                <div class="step-progress-bar">
                    <div class="progress-line-container" style="position: absolute; top: 27px; left: 60px; right: 60px; height: 2px; background: #222; z-index: 0;">
                        <div class="progress-line-active" style="position: absolute; top: 0; right: 0; height: 100%; width: {{ $progressWidth }}%; background: var(--wolf-gold); transition: width 0.8s ease;"></div>
                    </div>
                    
                    <div class="step-item {{ $currentStep >= 1 ? ($currentStep > 1 ? 'completed' : 'active') : '' }}">
                        <div class="step-icon"><i class="fas fa-box"></i></div>
                        <div class="step-label">استلام الطلب</div>
                    </div>
                    
                    <div class="step-item {{ $currentStep >= 2 ? ($currentStep > 2 ? 'completed' : 'active') : '' }}">
                        <div class="step-icon"><i class="fas fa-search-dollar"></i></div>
                        <div class="step-label">مراجعة الدفع</div>
                    </div>
                    
                    <div class="step-item {{ $currentStep >= 3 ? ($currentStep > 3 ? 'completed' : 'active') : '' }}">
                        <div class="step-icon"><i class="fas fa-cogs"></i></div>
                        <div class="step-label">جاري التنفيذ</div>
                    </div>
                    
                    <div class="step-item {{ $currentStep >= 4 ? 'completed' : '' }}">
                        <div class="step-icon"><i class="fas fa-check-double"></i></div>
                        <div class="step-label">تم التسليم</div>
                    </div>
                </div>

                <!-- Dynamic Status Message -->
                @php
                    $statusData = [
                        1 => ['icon' => 'fa-box', 'title' => 'طلبك قيد المراجعة', 'msg' => 'نقوم حالياً بمراجعة بيانات طلبك للتأكد من صحتها.'],
                        2 => ['icon' => 'fa-search-dollar', 'title' => 'جاري التحقق من الدفع', 'msg' => 'فريق المالية يراجع إيصال الدفع الخاص بك.'],
                        3 => ['icon' => 'fa-cogs', 'title' => 'جاري التنفيذ', 'msg' => 'بدأنا العمل على طلبك، انتظر قليلاً!'],
                        4 => ['icon' => 'fa-check-double', 'title' => 'تم اكتمال الطلب', 'msg' => 'تم تنفيذ طلبك بنجاح! شكراً لثقتك بنا.']
                    ];
                    $status = $statusData[$currentStep] ?? $statusData[1];
                @endphp

                <div class="status-card">
                    <div class="status-icon-container">
                        <i class="fas {{ $status['icon'] }}"></i>
                    </div>
                    <h3>{{ $status['title'] }}</h3>
                    <p style="opacity: 0.8;">{{ $status['msg'] }}</p>
                </div>
@endif

            <!-- Actions -->
            
            <!-- تعليمات: عرض تفاصيل الطلب فقط عند التسليم (track == 4) -->
            @if($order->track == 4)
            <style>
                .invoice-details-dropdown {
                    width: 100%;
                    margin-top: 20px;
                    border: 1px solid var(--wolf-gold);
                    border-radius: 8px;
                    background: rgba(212, 175, 55, 0.05);
                    overflow: hidden;
                    text-align: right;
                }
                .invoice-details-dropdown summary {
                    padding: 15px;
                    cursor: pointer;
                    font-weight: bold;
                    color: var(--wolf-gold);
                    list-style: none;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                .invoice-details-dropdown summary::-webkit-details-marker {
                    display: none;
                }
                .invoice-details-dropdown summary::after {
                    content: '▼';
                    font-size: 12px;
                    transition: transform 0.3s;
                }
                .invoice-details-dropdown[open] summary::after {
                    transform: rotate(180deg);
                }
                .invoice-details-content {
                    padding: 15px;
                    border-top: 1px solid rgba(212, 175, 55, 0.2);
                }
                .invoice-info-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                    margin-bottom: 20px;
                    font-size: 14px;
                    color: #ccc;
                }
                .invoice-products-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 10px;
                }
                .invoice-products-table th, .invoice-products-table td {
                    padding: 10px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                    text-align: right;
                    color: #ddd;
                }
                .invoice-products-table th {
                    color: var(--wolf-gold);
                    font-weight: normal;
                }
                .invoice-total {
                    margin-top: 15px;
                    text-align: left;
                    font-size: 18px;
                    color: var(--wolf-gold);
                    font-weight: bold;
                }
            </style>
            
            <details class="invoice-details-dropdown" open>
                <summary>عرض تفاصيل الفاتورة والمنتجات</summary>
                <div class="invoice-details-content">
                    @php
                        // Calculate total from items
                        $totalSumValue = $order_cons->sum('cost');
                        $currencyName = $order->currency ?? session('currencie_name') ?? 'USD'; 
                    @endphp
                    
                    @if(!empty($order->text_msg))
                    <div style="background: rgba(212, 175, 55, 0.05); border: 1px dashed var(--wolf-gold); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                        <h4 style="color: var(--wolf-gold); font-size: 16px; margin-bottom: 10px; font-weight: 700;"><i class="fa-solid fa-note-sticky me-2"></i> ملاحظات من الإدارة:</h4>
                        <p style="color: #ddd; font-size: 15px; margin: 0; line-height: 1.6;">{!! nl2br(e($order->text_msg)) !!}</p>
                    </div>
                    @endif
                    
                    <h4 style="color: var(--wolf-gold); font-size: 18px; margin-bottom: 20px; font-weight: 700; border-right: 3px solid var(--wolf-gold); padding-right: 15px;">معلومات العميل</h4>
                    <div class="invoice-info-grid" style="margin-bottom: 30px; gap: 15px;">
                        <div><strong style="color: var(--wolf-text-main);">الاسم:</strong> {{ $order->name ?? 'غير متوفر' }}</div>
                        <div><strong style="color: var(--wolf-text-main);">الهاتف:</strong> {{ $order->phone ?? 'غير متوفر' }}</div>
                        <div><strong style="color: var(--wolf-text-main);">البريد:</strong> {{ $order->email ?? 'غير متوفر' }}</div>
                        <div><strong style="color: var(--wolf-text-main);">طريقة الدفع:</strong> {{ $order->payment ?? 'غير متوفر' }}</div>
                    </div>

                    <h4 style="color: var(--wolf-gold); font-size: 18px; margin-bottom: 20px; font-weight: 700; border-right: 3px solid var(--wolf-gold); padding-right: 15px;">المنتجات</h4>
                    <style>
                        .new-invoice-table {
                            width: 100%;
                            border-collapse: collapse;
                            background-color: #0c0c0c;
                            color: #fff;
                            font-size: 14px;
                            direction: rtl;
                            margin-bottom: 20px;
                        }
                        .new-invoice-table th, .new-invoice-table td {
                            border: 1px solid rgba(212, 175, 55, 0.4);
                            padding: 12px 15px;
                            vertical-align: middle;
                        }
                        .new-invoice-table th {
                            background: rgba(212, 175, 55, 0.15);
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
                        .download-btn {
                            background-color: #d4af37;
                            color: #000;
                            font-weight: bold;
                            padding: 4px 10px;
                            border-radius: 4px;
                            text-decoration: none;
                            font-size: 12px;
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                        }
                        .download-btn:hover {
                            background-color: #b5952f;
                            color: #000;
                        }
                    </style>

                    <div style="background: #000; padding: 2px; border: 1px solid #d4af37; margin-bottom: 20px; border-radius: 8px; overflow: hidden;">
                        <h3 style="color: #d4af37; text-align: center; margin: 15px 0;">محتويات الطلب <i class="fas fa-box-open"></i></h3>
                        <div class="table-scroll-wrapper">
                            <table class="new-invoice-table" id="productsTable">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">نوع المنتج</th>
                                    <th style="width: 10%;">الخيارات</th>
                                    <th style="width: 15%;">الخيارات المختارة</th>
                                    <th style="width: 15%;">معلومات المنتج</th>
                                    <th style="width: 10%;">الملاحظات</th>
                                    <th style="width: 15%;">السعر</th>
                                    <th style="width: 20%;">تحميل الملف</th>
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
                                        
                                        if ($rowCount == 0) $rowCount = 1;
                                        $firstRow = true;
                                        $labelsHandled = [];
                                    @endphp

                                    @if(empty($flatOptions))
                                        <tr>
                                            <td class="main-product-name text-center">
                                                <div>{{ $item->title_post }}</div>
                                                @if($item->delivery_file)
                                                    <div class="mt-2">
                                                        <a href="{{ asset('storage/' . $item->delivery_file) }}" target="_blank" class="download-btn w-100 justify-content-center"><i class="fas fa-download"></i> تحميل المنتج</a>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-muted text-center">-</td>
                                            <td class="text-center">{{ $item->anser ?? '-' }}</td>
                                            <td class="text-center">-</td>
                                            <td class="text-center" style="font-size: 12px; color: #ddd;">{{ $item->text_msg ?? '-' }}</td>
                                            <td class="text-center">
                                                 <span class="price-tag">{{ number_format($item->cost, 2) }} {{ $currencyName }}</span>
                                            </td>
                                            <td class="text-center text-muted">
                                                @if(!$item->delivery_file) جاري التجهيز... @else راجع الرابط أعلاه @endif
                                            </td>
                                        </tr>
                                    @else
                                        @foreach($flatOptions as $index => $opt)
                                            <tr>
                                                @if($firstRow)
                                                    <td rowspan="{{ $rowCount }}" class="main-product-name text-center">
                                                        <div>{{ $item->title_post }}</div>
                                                        @if($item->delivery_file)
                                                            <div class="mt-2">
                                                                <a href="{{ asset('storage/' . $item->delivery_file) }}" target="_blank" class="download-btn w-100 justify-content-center"><i class="fas fa-download"></i> تحميل الكل</a>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    @php $firstRow = false; @endphp
                                                @endif

                                                @if(!in_array($opt['label'], $labelsHandled))
                                                    <td class="category-cell text-center" @if($opt['is_multi']) rowspan="{{ $opt['count'] }}" @endif>
                                                        {{ $opt['label'] }}
                                                    </td>
                                                    @php $labelsHandled[] = $opt['label']; @endphp
                                                @endif

                                                <td class="text-center">
                                                    @if(is_array($opt['val']) && isset($opt['val']['name']))
                                                        {{ $opt['val']['name'] }}
                                                    @else
                                                        {{ is_array($opt['val']) ? json_encode($opt['val'], JSON_UNESCAPED_UNICODE) : $opt['val'] }}
                                                    @endif
                                                </td>

                                                <td class="text-center" style="word-break: break-all;">
                                                    @if(!is_array($opt['val']) && (filter_var($opt['val'], FILTER_VALIDATE_EMAIL) || strlen($opt['val']) > 15))
                                                       <span class="text-info">{{ $opt['val'] }}</span>
                                                    @elseif(is_array($opt['val']) && isset($opt['val']['anser']))
                                                       <span class="text-info">{{ $opt['val']['anser'] }}</span>
                                                    @else
                                                       -
                                                    @endif
                                                </td>

                                                <td class="text-center" style="font-size: 12px; color: #ddd;">
                                                    {{ is_array($opt['val']) ? ($opt['val']['note'] ?? '-') : '-' }}
                                                </td>

                                                <td class="text-center">
                                                    @php
                                                        $price = 0;
                                                        if(is_array($opt['val']) && isset($opt['val']['price'])) $price = $opt['val']['price'];
                                                    @endphp
                                                    @if($price > 0)
                                                        <span class="price-tag">+{{ number_format($price, 2) }} {{ $currencyName }}</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <td class="text-center">
                                                    @if(is_array($opt['val']) && isset($opt['val']['delivery_file']))
                                                        <a href="{{ asset('storage/' . $opt['val']['delivery_file']) }}" target="_blank" class="download-btn"><i class="fas fa-download"></i> تحميل المرفق</a>
                                                    @else
                                                        <span style="color: #777; font-size: 11px;">جاري التجهيز...</span>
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
                                    <th colspan="1" class="text-success fs-5 text-end" dir="ltr" style="color: #28a745 !important;">{{ number_format($totalSumValue, 2) }} {{ $currencyName }}</th>
                                </tr>
                            </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="copy-btn-container" style="margin-top: 30px;">
                        <button onclick="copyTableData()" class="action-btn btn-outline" style="width: 100%; justify-content: center; border-style: dashed; background: rgba(255,255,255,0.02);">
                            <i class="fas fa-copy"></i> نسخ بيانات المنتجات
                        </button>
                    </div>

                    <div class="invoice-total">
                        الإجمالي: <span dir="ltr">{{ number_format($totalSumValue, 2) }} {{ $currencyName }}</span>
                    </div>
                </div>

                <script>
                    function copyTableData() {
                        const table = document.getElementById('productsTable');
                        let textToCopy = "";
                        
                        // Loop through rows
                        for (let i = 1; i < table.rows.length; i++) { // Skip header
                            const row = table.rows[i];
                            const type = row.innerText.includes('نوع المنتج') ? '' : (row.cells[0] ? row.cells[0].innerText.trim() : ''); // Rowspan handling is complex in JS, but let's try simple
                            // Better way: just get text from specific indices mapped to the new header
                            const productType = row.querySelector('.main-product-name') ? row.querySelector('.main-product-name').innerText.trim() : '';
                            const optionCat = row.querySelector('.category-cell') ? row.querySelector('.category-cell').innerText.trim() : '';
                            const selectedVal = row.cells[row.cells.length - 5] ? row.cells[row.cells.length - 5].innerText.trim() : '';
                            const productInfo = row.cells[row.cells.length - 4] ? row.cells[row.cells.length - 4].innerText.trim() : '';
                            const notes = row.cells[row.cells.length - 3] ? row.cells[row.cells.length - 3].innerText.trim() : '';
                            const price = row.cells[row.cells.length - 2] ? row.cells[row.cells.length - 2].innerText.trim() : '';

                            textToCopy += `المنتج: ${productType} | القسم: ${optionCat} | القيمة: ${selectedVal} | معلومات: ${productInfo} | ملاحظات: ${notes} | السعر: ${price}\n-------------------------\n`;
                        }

                        navigator.clipboard.writeText(textToCopy).then(() => {
                            if (typeof showLuxuryAlert !== 'undefined') showLuxuryAlert('تم نسخ بيانات المنتجات بنجاح!');
                            else alert('تم نسخ بيانات المنتجات بنجاح!');
                        }).catch(err => {
                            console.error('فشل النسخ: ', err);
                            if (typeof showLuxuryAlert !== 'undefined') showLuxuryAlert('فشلت عملية النسخ، يرجى المحاولة يدوياً.');
                            else alert('فشلت عملية النسخ، يرجى المحاولة يدوياً.');
                        });
                    }
                </script>
            </details>
            @endif

            <!-- Actions -->
            <div class="actions-bar">
                <button onclick="window.location.reload()" class="action-btn btn-primary">
                    <i class="fas fa-sync-alt"></i> تحديث الحالة
                </button>
                <button onclick="generateInvoicePDF()" class="action-btn btn-secondary">
                    <i class="fas fa-file-pdf"></i> حفظ PDF
                </button>
                <button onclick="window.print()" class="action-btn btn-outline" style="background: rgba(255,255,255,0.05); border-color: #444; color: #fff;">
                    <i class="fas fa-print"></i> طباعة الفاتورة
                </button>
                <button onclick="triggerModifyProof()" class="action-btn btn-outline" style="border-color: #28a745; color: #28a745;">
                    <i class="fas fa-file-invoice-dollar"></i> تعديل إثبات الدفع
                </button>
            </div>
            
             <a href="https://wa.me/YOUR_NUMBER" target="_blank" class="help-link">هل تحتاج إلى مساعدة؟ تواصل معنا</a>
             <div id="pdf-status" style="display:none; color: var(--wolf-gold); margin-top:10px;">جاري المعالجة...</div>

        </div>
    </div>
    
    <!-- PDF Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        function togglePrintMode() {
            const body = document.body;
            const btn = document.getElementById('printToggleBtn');
            const icon = btn.querySelector('i');
            const span = btn.querySelector('span');
            
            body.classList.toggle('print-mode');
            
            if (body.classList.contains('print-mode')) {
                icon.className = 'fas fa-moon';
                span.textContent = 'العودة للوضع الداكن';
            } else {
                icon.className = 'fas fa-print';
                span.textContent = 'تفعيل وضع الطباعة الأبيض';
            }
        }

        function generateInvoiceImage() {
            window.scrollTo(0, 0);
            const element = document.getElementById('invoiceCardArea');
            // Check if print mode is active to define background
            const isPrintMode = document.body.classList.contains('print-mode');
            const bgColor = isPrintMode ? "#ffffff" : "#121212";

            html2canvas(element, { backgroundColor: bgColor, scale: 2 }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'Wolf_Invoice_{{ $order->order_number ?? $order->order_id }}.png';
                link.href = canvas.toDataURL();
                link.click();
            });
        }

        function generateInvoicePDF() {
            window.scrollTo(0, 0);
            document.getElementById('pdf-status').style.display = 'block';
            const element = document.getElementById('invoiceCardArea');
            const isPrintMode = document.body.classList.contains('print-mode');
            const bgColor = isPrintMode ? "#ffffff" : "#121212";

            html2canvas(element, { backgroundColor: bgColor, scale: 2 }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF('p', 'mm', 'a4');
                const width = pdf.internal.pageSize.getWidth();
                const height = (canvas.height * width) / canvas.width;
                pdf.addImage(imgData, 'PNG', 0, 0, width, height);
                pdf.save('Wolf_Invoice_{{ $order->order_number ?? $order->order_id }}.pdf');
                document.getElementById('pdf-status').style.display = 'none';
            });
        }
    </script>

@include('partials.proof_overlay')

<script>
    function triggerModifyProof() {
        if (typeof openProofOverlay === 'function') {
            openProofOverlay(
                "{{ $order->order_id }}",
                "{{ number_format($order->total / session('currencie_cost', 1), 2) }} {{ session('currencie_name', 'USD') }}",
                "{{ $order->payment ?? 'حوالة بنكية / محفظة' }}"
            );
        }
    }
</script>
@endsection