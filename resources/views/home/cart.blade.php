@guest
    @php
        header('Location: /user/login');
    @endphp
@endguest

@extends('layouts.home')

@section('styles')
    <link rel="stylesheet" href="{{ url('css/main/shared/intro_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/cart.css') }}">
    <style>
        /* ═══════════════════════════════════════════════════════
           WOLF STATION CART — Senior UI/UX Overhaul
           ═══════════════════════════════════════════════════════ */

        /* ── Design Tokens ── */
        :root {
            --card-bg: rgba(255, 255, 255, 0.025);
            --card-border: rgba(212, 175, 55, 0.08);
            --card-border-hover: rgba(212, 175, 55, 0.25);
            --card-radius: 18px;
            --gold: var(--wolf-gold, #d4af37);
            --gold-glow: rgba(212, 175, 55, 0.15);
            --surface-dark: #0a0a0a;
            --surface-elevated: #111;
            --text-primary: #fff;
            --text-secondary: rgba(255,255,255,0.55);
            --transition-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── Product Card Shell — Auto Height, Fixed Width ── */
        .cart-products-wrapper {
            overflow: visible !important;
        }
        .cart-product-container {
            background: var(--card-bg) !important;
            border: 1px solid var(--card-border) !important;
            border-radius: var(--card-radius) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            margin: 0 auto 24px auto !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            height: auto !important;
            overflow: hidden !important;
            transition: border-color 0.35s var(--transition-smooth),
                        box-shadow 0.35s var(--transition-smooth),
                        transform 0.35s var(--transition-smooth);
        }
        .cart-product-container:hover {
            border-color: var(--card-border-hover) !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.45), 0 0 0 1px var(--card-border-hover);
            transform: translateY(-2px);
        }

        /* ── Product Layout (Image + Details) ── */
        .cart-product-layout {
            padding: 20px !important;
            display: flex !important;
            gap: 24px !important;
            align-items: flex-start !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }
        .cart-product-layout > * {
            max-width: 100% !important;
            min-width: 0 !important;
        }

        /* ── Product Image ── */
        .cart-product-image-compact {
            width: 130px !important;
            height: 130px !important;
            min-width: 130px;
            flex-shrink: 0 !important;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.06);
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        }
        .cart-product-image-compact img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s var(--transition-smooth);
        }
        .cart-product-container:hover .cart-product-image-compact img {
            transform: scale(1.05);
        }

        /* ── Image Column Wrapper ── */
        .cart-image-column {
            flex-shrink: 0 !important;
        }

        /* ── Header Row (Tabs + Qty) ── */
        .cart-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            flex-shrink: 0 !important;
            margin-bottom: 8px;
        }

        /* ── Product Details Column ── */
        .cart-product-details {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            overflow: hidden;
        }

        /* ── Options Area — No scrolling, full height ── */
        .options-section {
            overflow: visible !important;
            word-break: break-word;
            max-width: 100% !important;
        }

        /* ── Product Name ── */
        .product-name {
            font-size: 1.15rem !important;
            font-weight: 700 !important;
            color: var(--text-primary);
            margin-bottom: 4px !important;
            line-height: 1.4;
            max-width: 100% !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }

        /* ── Tabs ── */
        .cart-tabs-compact {
            display: flex;
            gap: 4px;
            background: rgba(255,255,255,0.03);
            border-radius: 10px;
            padding: 3px;
            max-width: 100% !important;
            overflow: hidden !important;
        }
        .cart-tab {
            color: var(--text-secondary) !important;
            background: transparent !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            cursor: pointer;
            transition: all 0.25s var(--transition-smooth) !important;
        }
        .cart-tab:hover {
            color: var(--text-primary) !important;
            background: rgba(255,255,255,0.05) !important;
        }
        .cart-tab.active {
            color: #000 !important;
            background: var(--gold) !important;
        }

        /* ── Tab Content Visibility ── */
        .cart-tab-content {
            display: none !important;
        }
        .cart-tab-content.active {
            display: block !important;
            animation: fadeSlideIn 0.3s var(--transition-smooth);
        }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Quantity Counter (Glassmorphism) ── */
        .luxury-qty-counter-compact {
            display: inline-flex !important;
            align-items: center;
            background: rgba(255, 255, 255, 0.03); /* Semi-transparent */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            overflow: hidden;
            height: 38px !important;
            width: auto !important;
            min-width: 110px;
            flex-shrink: 0 !important;
            transition: all 0.3s ease;
        }
        .luxury-qty-counter-compact:hover {
            border-color: rgba(212, 175, 55, 0.3);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            transform: translateY(-1px);
        }
        .luxury-qty-btn-sm {
            background: transparent !important;
            border: none !important;
            color: var(--gold) !important;
            font-size: 1.1rem !important;
            font-weight: 400 !important;
            width: 36px !important;
            height: 100% !important;
            padding: 0 !important;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .luxury-qty-btn-sm:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            color: #fff !important;
            text-shadow: 0 0 8px var(--gold);
        }
        .luxury-qty-input-sm {
            background: transparent !important;
            border: none !important;
            border-left: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.05) !important;
            color: #fff !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            text-align: center;
            width: 46px !important;
            padding: 0 !important;
        }

        /* ── Options Wrapper ── */
        .cart-options-wrapper {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 12px;
            margin-top: 4px;
            max-width: 100% !important;
            overflow: hidden !important;
        }

        /* ── Option Group Label ── */
        .option-group {
            margin-bottom: 16px !important;
            max-width: 100% !important;
        }
        .option-group:last-child {
            margin-bottom: 0 !important;
        }
        .option-group label.form-label {
            color: var(--gold) !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            margin-bottom: 10px !important;
            display: block;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        /* ══ OPTIONS GRID — Dynamic Flex ══ */
        .option-grid-wrapper {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        /* Items shrink to fit content */
        .option-grid-item {
            flex: 0 0 auto !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }
        /* Text inputs always span full width */
        .option-grid-item--full {
            flex: 1 1 100% !important;
        }

        /* ── Option Button ── */
        .option-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            max-width: 100% !important;
            min-width: 0 !important;
            min-height: 38px;
            background: var(--surface-elevated);
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            padding: 6px 16px;
            text-align: center;
            transition: all 0.25s var(--transition-smooth);
            margin: 0 !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }
        .option-btn:hover {
            border-color: rgba(212,175,55,0.4);
            color: var(--text-primary);
            background: rgba(212,175,55,0.06);
            transform: translateY(-1px);
        }
        .cart-option-input:checked + .option-btn {
            background: linear-gradient(135deg, var(--gold) 0%, #c9a020 100%) !important;
            border-color: var(--gold) !important;
            color: #000 !important;
            font-weight: 800 !important;
            box-shadow: 0 4px 18px var(--gold-glow), inset 0 1px 0 rgba(255,255,255,0.2);
            transform: translateY(-1px);
        }

        /* ── Extra Cost Label (below option button) ── */
        .extra-cost-label {
            font-size: 11px !important;
            color: var(--gold) !important;
            font-weight: 600;
            direction: ltr;
            unicode-bidi: isolate;
            text-align: center;
            margin-top: 4px;
            opacity: 0.85;
        }

        /* ── Text Input ── */
        .cart-option-input-text {
            background: var(--surface-dark) !important;
            border: 1px solid #2a2a2a !important;
            color: var(--text-primary) !important;
            border-radius: 12px !important;
            padding: 12px 16px !important;
            font-size: 14px !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .cart-option-input-text:focus {
            border-color: var(--gold) !important;
            box-shadow: 0 0 0 3px var(--gold-glow) !important;
            outline: none;
        }
        .cart-option-input-text::placeholder {
            color: rgba(255,255,255,0.25);
        }

        /* ── Select Dropdown ── */
        .cart-option-select {
            background: var(--surface-dark) !important;
            color: var(--text-primary) !important;
            border: 1px solid #2a2a2a !important;
            border-radius: 12px !important;
            padding: 10px 16px !important;
            font-size: 14px !important;
            cursor: pointer;
            transition: border-color 0.25s ease;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }
        .cart-option-select:focus {
            border-color: var(--gold) !important;
            box-shadow: 0 0 0 3px var(--gold-glow) !important;
        }

        /* ══ LINE TOTAL — centered below options ══ */
        .line-total-luxury-compact {
            background: linear-gradient(135deg, rgba(212,175,55,0.04) 0%, rgba(212,175,55,0.01) 100%) !important;
            border: 1px solid rgba(212,175,55,0.2) !important;
            border-radius: 14px !important;
            padding: 12px 16px !important;
            margin-top: 16px !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 2px;
        }
        .price-summary-label-luxury {
            color: var(--text-secondary) !important;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .price-summary-amount-luxury {
            color: var(--gold) !important;
            font-size: 1.8rem !important;
            font-weight: 900 !important;
            letter-spacing: -0.5px;
            text-shadow: 0 0 20px var(--gold-glow);
            direction: ltr !important;
            unicode-bidi: isolate !important;
            display: inline-block;
            font-family: 'Fredoka', sans-serif;
        }

        /* ── Remove Button — inline strip at top of card ── */
        .remove-cart-btn {
            flex-shrink: 0 !important;
            display: flex;
            align-items: center;
            align-self: flex-start;
            background: rgba(220, 53, 69, 0.06) !important;
            border: none !important;
            border-bottom: 1px solid rgba(220, 53, 69, 0.1) !important;
            color: #dc3545 !important;
            padding: 8px 18px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            gap: 6px;
        }
        .remove-cart-btn:hover {
            background: rgba(220, 53, 69, 0.12) !important;
        }
        .remove-cart-btn i {
            font-size: 11px;
        }

        /* ── Product Thumbnails ── */
        .product-thumbnails {
            display: flex;
            gap: 6px;
            margin-top: 8px;
            justify-content: center;
        }
        .product-thumbnails .thumbnail {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid transparent;
            cursor: pointer;
            transition: border-color 0.2s ease;
            opacity: 0.6;
        }
        .product-thumbnails .thumbnail.active,
        .product-thumbnails .thumbnail:hover {
            border-color: var(--gold);
            opacity: 1;
        }
        .product-thumbnails .thumbnail img {
            width: 100%; height: 100%; object-fit: cover;
        }

        /* ── Options Already Selected (badges) ── */
        .custom-option-badge {
            background: rgba(212,175,55,0.06);
            border: 1px solid rgba(212,175,55,0.15);
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            color: var(--text-primary);
        }

        /* ══════════════════════════
           PREMIUM SECTION / HEADER
           ══════════════════════════ */
        .premium-section-title {
            color: var(--text-primary) !important;
            display: flex;
            align-items: center;
            font-size: 1.4rem;
            font-weight: 700;
        }
        .premium-section-title i {
            color: var(--gold) !important;
            filter: drop-shadow(0 0 6px var(--gold-glow));
        }

        /* ══════════════════════════
           SIDEBAR — Sticky & Robust
           ══════════════════════════ */
        .col-lg-4 > .cart_sidebar_wrapper {
            position: sticky !important;
            top: 100px !important;
            z-index: 10;
            height: fit-content;
        }

        /* ── Sidebar Cards ── */
        .sidebar-card {
            background: var(--card-bg) !important;
            border: 1px solid var(--card-border) !important;
            border-radius: var(--card-radius) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 24px !important;
        }

        /* ── Coupon Section ── */
        .coupon-input-group {
            display: flex;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .coupon-input-group:focus-within {
            border-color: var(--gold) !important;
            box-shadow: 0 0 0 3px var(--gold-glow) !important;
        }
        .coupon-input {
            flex: 1;
            background: var(--surface-dark) !important;
            border: none !important;
            color: var(--text-primary) !important;
            padding: 12px 16px;
            font-size: 14px;
        }
        .coupon-btn {
            background: var(--gold) !important;
            color: #000 !important;
            font-weight: 700 !important;
            border: none !important;
            padding: 12px 20px;
            cursor: pointer;
            transition: filter 0.2s ease;
            white-space: nowrap;
        }
        .coupon-btn:hover {
            filter: brightness(1.1);
        }

        /* ── Order Summary ── */
        .price-summary-label {
            color: var(--text-secondary);
            font-size: 14px;
        }
        .price-summary-box-compact hr {
            border-color: rgba(212,175,55,0.15) !important;
            margin: 20px 0;
        }

        /* ── Checkout Button ── */
        .reserve-button {
            background: linear-gradient(135deg, #d4af37 0%, #b8941e 100%) !important;
            color: #000 !important;
            font-weight: 800 !important;
            font-size: 1.05rem !important;
            border: none !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 20px var(--gold-glow) !important;
            transition: all 0.3s var(--transition-smooth) !important;
            letter-spacing: 0.3px;
        }
        .reserve-button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 28px rgba(212,175,55,0.35) !important;
            filter: brightness(1.08);
        }
        .reserve-button:active {
            transform: translateY(0) !important;
        }

        /* ── Discount Row ── */
        .discount-row {
            color: #38a169;
        }

        /* ══════════════════════════
           RESPONSIVE
           ══════════════════════════ */
        @media (max-width: 991px) {
            .cart-product-layout {
                flex-direction: column !important;
                align-items: center !important;
                padding: 16px !important;
            }
            .cart-product-image-compact {
                width: 100px !important;
                height: 100px !important;
                min-width: 100px;
            }
            .cart-product-details {
                width: 100%;
                text-align: center;
            }
            .option-grid-wrapper {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            .col-lg-4 > .cart_sidebar_wrapper {
                position: static !important;
            }
        }

        @media (max-width: 576px) {
            .cart-product-layout {
                padding: 12px !important;
                gap: 12px !important;
            }
            .cart-product-image-compact {
                width: 80px !important;
                height: 80px !important;
                min-width: 80px;
            }
            .option-grid-wrapper {
                grid-template-columns: 1fr !important;
            }
            .price-summary-amount-luxury {
                font-size: 1.3rem !important;
            }
            .premium-section-title {
                font-size: 1.1rem;
            }
        }

        /* ══ SIDEBAR STICKY FIX ══ */
        .cart_page .row.g-4 {
            align-items: flex-start !important;
        }
        .cart_sidebar_wrapper {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 100px !important;
            z-index: 100 !important;
        }
    </style>
@endsection

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="route_card d-flex align-items-center p-4 rounded-4 luxury-intro-card">
                <div class="intro-icon-box me-lg-5 me-4 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div class="intro-text-content">
                    <h1 class="mb-1 fw-bold">سلة التسوق</h1>
                    <p class="intro-text mb-2">{{ __('cart.intro') }}</p>
                    <ul class="d-flex align-items-center gap-2 list-unstyled mb-0 breadcrumb-luxury">
                        <li><a href="{{ url('/') }}">{{ __('cart.home') }}</a></li>
                        <li class="separator">/</li>
                        <li class="current">سلة التسوق</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @if ($cart && $cart->count() > 0)
        @php
            // ✅ تعليق عربي: حساب الإجماليات بدقة (الأساسي + الإضافي)
            $subTotal = $cart->sum(function ($item) {
                return ($item->cost ?: ($item->post->le ?? 0)) * $item->add;
            });
            $optionsTotal = $cart->sum(function ($item) {
                return ($item->options_extra ?? 0) * $item->add;
            });
            $totalCost = $subTotal + $optionsTotal;

            // ✅ إضافة حساب التخفيض من الجلسة (Session) عند الإنطلاق
            $discountValue = 0;
            if(session()->has('applied_coupon')) {
                $appliedCoupon = session('applied_coupon');
                if ($appliedCoupon['type'] === 'percentage') {
                    $discountValue = $totalCost * ($appliedCoupon['cost'] / 100);
                } else {
                    $discountValue = $appliedCoupon['cost']; // fixed amount
                }
                
                // منع التخفيض من أن يكسر الإجمالي
                if($discountValue > $totalCost) {
                    $discountValue = $totalCost;
                }
                $totalCost -= $discountValue;
            }
        @endphp
        <section class="cart_page py-5">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                    <h3 class="fw-bold premium-section-title mb-0">
                        <i class="fa-solid fa-cart-shopping me-2"></i>
                        {{ __('cart.products_in_cart') }}
                    </h3>
                </div>

                <div class="row g-4" style="align-items: flex-start !important;">
                    <div class="col-lg-8" style="min-width: 0 !important; overflow: visible !important;">
                        <div class="cart-products-wrapper">

                @foreach ($cart as $cartItem)
                    @if ($cartItem->post)
                        @php
                            // {{-- تعليق عربي: جلب تفاصيل المنتج والأسعار والخيارات --}}
                            $post = $cartItem->post;
                            $prices = $post->prices()->active()->get();
                            $options = \App\Models\PostOption::where('post_id', $post->post_id)
                                ->where('is_active', 1)
                                ->with(['options', 'inputs', 'selects'])
                                ->get();

                            try {
                                $post_cons = \App\Models\Post_con::where('post_id', $post->post_id)->get();
                            } catch (\Exception $e) {
                                $post_cons = collect();
                            }
                            
                            $hasPrices = $prices->count() > 0;
                            $hasOptions = $options->count() > 0 || $post_cons->count() > 0;

                            $mainImage = $post->img;
                            $hasMainImage = !empty($post->img);

                            // إذا لم توجد صورة رئيسية، استخدم أول صورة فرعية
                            if (!$hasMainImage && $post->imgposts && $post->imgposts->count() > 0) {
                                $mainImage = $post->imgposts->first()->img;
                                $mainImagePath = url('imgs/imgposts', $mainImage);
                            } else {
                                $mainImagePath = url('imgs/posts', $mainImage);
                            }
                        @endphp

                            <div class="cart-product-container" id="cart-item-{{ $cartItem->cart_id }}">
                                <button type="button" class="remove-cart-btn" onclick="removeCartItem({{ $cartItem->cart_id }})">
                                    <i class="fas fa-trash-alt"></i>
                                    {{ __('cart.remove_from_cart') }}
                                </button>

                            <div class="cart-product-layout">
                                <div class="cart-image-column">
                                    <div class="cart-product-image-compact">
                                        <img id="main-image-{{ $post->post_id }}" src="{{ $mainImagePath }}" alt="{{ $post->name }}">
                                    </div>

                                    @if ($hasMainImage || ($post->imgposts && $post->imgposts->count() > 0))
                                        <div class="product-thumbnails">
                                            @if ($hasMainImage)
                                                <div class="thumbnail {{ !$post->imgposts || $post->imgposts->count() == 0 ? 'active' : '' }}"
                                                    onclick="changeImage('{{ $post->post_id }}', '{{ url('imgs/posts', $post->img) }}', this)">
                                                    <img src="{{ url('imgs/posts', $post->img) }}" alt="{{ $post->name }}">
                                                </div>
                                            @endif

                                            @if ($post->imgposts && $post->imgposts->count() > 0)
                                                @foreach ($post->imgposts as $index => $imgpost)
                                                    <div class="thumbnail {{ !$hasMainImage && $index == 0 ? 'active' : '' }}"
                                                        onclick="changeImage('{{ $post->post_id }}', '{{ url('imgs/imgposts', $imgpost->img) }}', this)">
                                                        <img src="{{ url('imgs/imgposts', $imgpost->img) }}" alt="{{ $post->name }}">
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="cart-product-details">
                                    <div class="cart-header-row">
                                        <div class="cart-tabs-compact border-0 m-0">
                                            <button class="cart-tab active" onclick="switchTab(event, 'details-{{ $cartItem->cart_id }}')">
                                                التفاصيل
                                            </button>
                                            <button class="cart-tab" onclick="switchTab(event, 'description-{{ $cartItem->cart_id }}')">
                                                الوصف
                                            </button>
                                            <button class="cart-tab" onclick="switchTab(event, 'rating-{{ $cartItem->cart_id }}')">
                                                التقييمات
                                            </button>
                                        </div>
                                        
                                        <div class="luxury-qty-counter-compact input-group">
                                            <button class="btn luxury-qty-btn-sm minus" type="button"
                                                onclick="changeQty({{ $cartItem->cart_id }}, -1)">-</button>
                                            <input type="text" class="form-control luxury-qty-input-sm text-center"
                                                id="qty-{{ $cartItem->cart_id }}" value="{{ $cartItem->add }}" readonly>
                                            <button class="btn luxury-qty-btn-sm plus" type="button"
                                                onclick="changeQty({{ $cartItem->cart_id }}, 1)">+</button>
                                        </div>
                                    </div>

                                    <div id="details-{{ $cartItem->cart_id }}" class="cart-tab-content active">
                                        <h2 class="product-name">{{ $post->name }}</h2>

                                         <div class="options-section">
                                            @if ($hasOptions)
                                                <div class="cart-options-wrapper mt-2" id="options-wrapper-{{ $cartItem->cart_id }}" data-cart-id="{{ $cartItem->cart_id }}">
                                                    <h6 class="text-white extra-small-title fw-bold mb-2">
                                                        <i class="fas fa-sliders-h me-2" style="color:var(--wolf-gold);"></i>
                                                        تعديل خيارات المنتج:
                                                    </h6>
                                                     @foreach ($options as $option)
                                                         <div class="option-group mb-3" data-option-id="{{ $option->id }}" data-depends-on="{{ $option->depends_on_option_id }}" data-depends-value="{{ $option->depends_on_value }}">
                                                             <label class="form-label fw-bold text-white small mb-2">{{ $option->name }}:</label>
                                                             
                                                             @if ($option->type == 'options')
                                                                 <div class="option-grid-wrapper">
                                                                     @foreach ($option->options as $opt)
                                                                          @php
                                                                              $isSelected = false;
                                                                              $optionKey = $option->name;
                                                                              if (isset($cartItem->options_json[$optionKey])) {
                                                                                  $savedOptions = $cartItem->options_json[$optionKey];
                                                                                  
                                                                                  // Convert to array for unified checking
                                                                                  $savedValues = is_array($savedOptions) ? $savedOptions : [$savedOptions];
                                                                                  
                                                                                  foreach($savedValues as $sv) {
                                                                                      $valToMatch = is_array($sv) && isset($sv['name']) ? $sv['name'] : (string)$sv;
                                                                                      if (trim(strtolower($valToMatch)) === trim(strtolower($opt->name))) {
                                                                                          $isSelected = true;
                                                                                          break;
                                                                                      }
                                                                                  }
                                                                              }
                                                                          @endphp
                                                                         <div class="option-grid-item">
                                                                             <div class="form-check p-0 m-0">
                                                                                 @if ($option->depends_on_option_id)
                                                                                     <input class="form-check-input d-none cart-option-input" type="checkbox" 
                                                                                            name="options_{{ $cartItem->cart_id }}[opt_{{ $option->id }}][]" 
                                                                                            id="opt-{{ $cartItem->cart_id }}-{{ $opt->id }}" 
                                                                                            value="{{ $opt->id }}"
                                                                                            data-name="{{ $opt->name }}"
                                                                                            {{ $isSelected ? 'checked' : '' }}
                                                                                            onchange="updateCartOptions({{ $cartItem->cart_id }})">
                                                                                 @else
                                                                                     <input class="form-check-input d-none cart-option-input" type="radio" 
                                                                                            name="options_{{ $cartItem->cart_id }}[opt_{{ $option->id }}]" 
                                                                                            id="opt-{{ $cartItem->cart_id }}-{{ $opt->id }}" 
                                                                                            value="{{ $opt->id }}"
                                                                                            data-name="{{ $opt->name }}"
                                                                                            {{ $isSelected ? 'checked' : '' }}
                                                                                            onchange="updateCartOptions({{ $cartItem->cart_id }})">
                                                                                 @endif
                                                                                 <label class="option-btn {{ $isSelected ? 'active' : '' }}" 
                                                                                        for="opt-{{ $cartItem->cart_id }}-{{ $opt->id }}">
                                                                                     {{ $opt->name }} 
                                                                                 </label>
                                                                             </div>
                                                                             @if($opt->price > 0)
                                                                                 <div class="extra-cost-label text-center mt-1" style="color:var(--wolf-gold); font-size: 11px; font-weight: 600; direction: ltr; unicode-bidi: isolate;">
                                                                                     {{ number_format($opt->price / $currency->cost, 2, '.', '') }} {{ $currency->name }}
                                                                                 </div>
                                                                             @endif
                                                                         </div>
                                                                     @endforeach
                                                                 </div>
                                                             @elseif($option->type == 'select')
                                                                 <div class="option-grid-wrapper">
                                                                     @foreach ($option->selects as $sel)
                                                                         @php
                                                                             $isSelected = false;
                                                                             if (isset($cartItem->options_json[$option->name])) {
                                                                                 $savedSelects = (array) $cartItem->options_json[$option->name];
                                                                                 $isSelected = in_array($sel->name, $savedSelects);
                                                                             }
                                                                         @endphp
                                                                         <div class="option-grid-item">
                                                                             <div class="form-check p-0 m-0">
                                                                                 @if ($option->depends_on_option_id)
                                                                                     <input class="form-check-input d-none cart-option-input" type="checkbox" 
                                                                                            name="options_{{ $cartItem->cart_id }}[{{ $option->name }}][]" 
                                                                                            id="sel-{{ $cartItem->cart_id }}-{{ $loop->index }}" 
                                                                                            value="{{ $sel->name }}"
                                                                                            {{ $isSelected ? 'checked' : '' }}
                                                                                            onchange="updateCartOptions({{ $cartItem->cart_id }})">
                                                                                 @else
                                                                                     <input class="form-check-input d-none cart-option-input" type="radio" 
                                                                                            name="options_{{ $cartItem->cart_id }}[{{ $option->name }}]" 
                                                                                            id="sel-{{ $cartItem->cart_id }}-{{ $loop->index }}" 
                                                                                            value="{{ $sel->name }}"
                                                                                            {{ $isSelected ? 'checked' : '' }}
                                                                                            onchange="updateCartOptions({{ $cartItem->cart_id }})">
                                                                                 @endif
                                                                                 <label class="option-btn {{ $isSelected ? 'active' : '' }}" 
                                                                                        for="sel-{{ $cartItem->cart_id }}-{{ $loop->index }}">
                                                                                     {{ $sel->name }}
                                                                                 </label>
                                                                             </div>
                                                                         </div>
                                                                     @endforeach
                                                                 </div>
                                                             @elseif($option->type == 'input')
                                                                 <div class="option-grid-wrapper">
                                                                     @foreach ($option->inputs as $inp)
                                                                         @php
                                                                             $currentVal = $cartItem->options_json[$inp->name] ?? '';
                                                                         @endphp
                                                                         <div class="option-grid-item option-grid-item--full">
                                                                            <input type="text" class="form-control cart-option-input-text cart-option-input" 
                                                                                   name="options_{{ $cartItem->cart_id }}[{{ $inp->name }}]" 
                                                                                   value="{{ $currentVal }}"
                                                                                   placeholder="{{ $inp->name }}"
                                                                                   onblur="updateCartOptions({{ $cartItem->cart_id }})"
                                                                                   style="height: 50px;">
                                                                         </div>
                                                                     @endforeach
                                                                 </div>
                                                             @endif
                                                         </div>
                                                     @endforeach
                                                </div>{{-- END .cart-options-wrapper --}}
                                                
                                                @if($post_cons->count() > 0)
                                                <div class="cart-legacy-options-wrapper mt-3">
                                                    <h6 class="text-white extra-small-title fw-bold mb-2">
                                                        <i class="fas fa-list me-2" style="color:var(--wolf-gold);"></i>
                                                        خيارات المنتج الأساسية:
                                                    </h6>
                                                    @foreach ($post_cons as $post_con)
                                                        <div class="option-group mb-3 legacy-option-group">
                                                            <label class="form-label fw-bold text-white small mb-2">{{ $post_con->name }}:</label>
                                                            <select required name="legacy_options_{{ $cartItem->cart_id }}[{{ $post_con->name }}]" class="form-select cart-option-input cart-legacy-select" onchange="updateCartOptions({{ $cartItem->cart_id }})">
                                                                <option value="" disabled selected>-- اختر {{ $post_con->name }} --</option>
                                                                @php
                                                                    $post_con_ins = \App\Models\Post_con_in::where('post_con_id', $post_con->post_con_id)->get();
                                                                    $savedLegacy = '';
                                                                    if (isset($cartItem->options_json[$post_con->name])) {
                                                                        $savedLegacy = $cartItem->options_json[$post_con->name];
                                                                    }
                                                                @endphp
                                                                @foreach ($post_con_ins as $post_con_in)
                                                                    <option value="{{ $post_con_in->name }}" {{ $savedLegacy == $post_con_in->name ? 'selected' : '' }}>
                                                                        {{ $post_con_in->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @endif

                                             @elseif($cartItem->options_json)
                                                 <label class="option-label" style="font-size: 16px;">الخيارات المختارة:</label>
                                                 <div class="d-flex flex-wrap gap-2">
                                                     @foreach($cartItem->options_json as $key => $value)
                                                         <div class="custom-option-badge">
                                                             <span style="color:var(--wolf-gold);">{{ is_numeric($key) ? '' : $key . ': ' }}</span>
                                                             @if(is_array($value))
                                                                 {{ $value['name'] }}
                                                                 @if(isset($value['price']) && $value['price'] > 0)
                                                                     ( {{ number_format($value['price'] / $currency->cost, 2, '.', '') }} {{ $currency->name }} )
                                                                 @endif
                                                             @else
                                                                 {{ $value }}
                                                             @endif
                                                         </div>
                                                     @endforeach
                                                 </div>
                                             @endif

                                        </div>{{-- END .options-section --}}

                                            <div class="line-total-luxury-compact">
                                                <div class="price-summary-label-luxury">الإجمالي لهذا المنتج</div>
                                                <div class="price-summary-amount-luxury" id="line-total-{{ $cartItem->cart_id }}">
                                                    <span dir="ltr">{{ number_format(($cartItem->total_price * $cartItem->add) / $currency->cost, 2, '.', '') }} {{ $currency->name }}</span>
                                                </div>
                                            </div>
                                    </div>{{-- END .cart-tab-content #details --}}

                                    <div id="description-{{ $cartItem->cart_id }}" class="cart-tab-content">
                                        <div class="description-content p-3">
                                            <div class="text-white" style="line-height: 1.8; font-size: 0.95rem; opacity: 0.9;">
                                                @if(!empty($post->text) && strlen(strip_tags($post->text)) > 0)
                                                    {!! $post->text !!}
                                                @else
                                                    <p class="text-muted text-center mb-0">-- لا يوجد وصف لهذا المنتج --</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div id="rating-{{ $cartItem->cart_id }}" class="cart-tab-content">
                                        <div class="description-content p-4 text-center">
                                            <div class="mb-3">
                                                <i class="fas fa-star fa-2x" style="color: #333;"></i>
                                                <i class="fas fa-star fa-3x mx-2" style="color: var(--wolf-gold);"></i>
                                                <i class="fas fa-star fa-2x" style="color: #333;"></i>
                                            </div>
                                            <h5 class="text-white fw-bold mb-2">التقييمات قريباً</h5>
                                            <p class="text-muted small">نعمل حالياً على تفعيل نظام التقييمات لهذا المنتج.</p>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

                        </div>{{-- End cart-products-wrapper --}}

                </div> <!-- End col-lg-8 -->

                <div class="col-lg-4">
                    <div class="cart_sidebar_wrapper d-flex flex-column gap-4" style="position: -webkit-sticky; position: sticky; top: 100px; z-index: 100; align-self: flex-start;">
                            <!-- Coupon Box -->
                            <div class="cart-product-container p-4" style="background: rgba(212, 175, 55, 0.03);">
                                 <h5 class="premium-section-title small mb-4 text-white">
                                     <i class="fas fa-ticket-alt me-2"></i>
                                     هل لديك كود خصم؟
                                 </h5>
                                 <div class="coupon-section">
                                     <div class="coupon-input-group mt-0">
                                         <input type="text" id="coupon_code" class="coupon-input" placeholder="ادخل كود الخصم" autocomplete="off">
                                         <button onclick="applyCoupon()" class="coupon-btn" id="apply-coupon-btn">تطبيق</button>
                                     </div>
                                     <div id="coupon-message" class="mt-2" style="font-size: 12px; font-weight: 600; display: none;"></div>
                                 </div>
                            </div>

                            <!-- Order Summary Box -->
                            <div class="cart-product-container p-4">
                                 <h4 class="premium-section-title mb-4 text-white">
                                     <i class="fas fa-calculator me-2"></i>
                                     ملخص الطلب
                                 </h4>

                                 <div class="price-summary-box-compact">
                                     <div class="d-flex justify-content-between align-items-center mb-3">
                                         <span class="price-summary-label">عدد المنتجات:</span>
                                         <span class="fw-bold text-white" id="base-total" style="font-family: 'Fredoka', sans-serif;">
                                             {{ $cart_count }}
                                         </span>
                                     </div>

                                     <!-- Detailed Product Breakdown -->
                                     <div class="product-breakdown mb-3">
                                        @foreach($cart as $index => $item)
                                            <div class="d-flex justify-content-between align-items-center mb-2 product-summary-item {{ $index >= 2 ? 'd-none hidden-product' : '' }}">
                                                <span class="text-white small" style="opacity: 0.8;">{{ $item->post->name }} ({{ $item->add }}):</span>
                                                <span class="text-white small fw-bold" style="direction: ltr;">
                                                    {{ number_format(($item->total_price * $item->add) / $currency->cost, 2, '.', '') }} {{ $currency->name }}
                                                </span>
                                            </div>
                                        @endforeach
                                        
                                        @if($cart->count() > 2)
                                            <div class="text-center mt-2">
                                                <span id="see-more-products" style="cursor: pointer; color: var(--wolf-gold); font-size: 0.85rem; text-decoration: underline;">
                                                    عرض المزيد ({{ $cart->count() - 2 }}+)
                                                </span>
                                            </div>
                                        @endif
                                     </div>

                                     <script>
                                        document.getElementById('see-more-products')?.addEventListener('click', function() {
                                            document.querySelectorAll('.hidden-product').forEach(el => {
                                                el.classList.remove('d-none');
                                            });
                                            this.parentElement.style.display = 'none';
                                        });
                                     </script>

                                     <div class="d-flex justify-content-between align-items-center mb-3">
                                         <span class="price-summary-label">الخيارات الإضافية:</span>
                                         <span class="fw-bold text-white" id="options-total" style="direction: ltr; display: inline-block;">
                                             {{ number_format($optionsTotal / $currency->cost, 2, '.', '') }} {{ $currency->name }}
                                         </span>
                                     </div>

                                     <div id="discount-row" class="d-flex justify-content-between align-items-center mb-3 discount-row" style="display: {{ $discountValue > 0 ? 'flex' : 'none' }} !important;">
                                         <span class="price-summary-label" style="color: #38a169;">الخصم:</span>
                                         <span class="fw-bold" id="discount-amount" style="direction: ltr; display: inline-block;">- {{ number_format($discountValue / $currency->cost, 2, '.', '') }} {{ $currency->name }}</span>
                                     </div>

                                     <hr style="border-color: rgba(212, 175, 55, 0.2); margin: 20px 0;">

                                     <div class="d-flex justify-content-between align-items-center mb-4">
                                         <span class="price-summary-label" style="font-size: 1.1rem; font-weight: 700;">الإجمالي:</span>
                                         <span class="price-summary-amount-luxury" style="font-size: 1.8rem !important;" id="grand-total" {!! $discountValue > 0 ? 'data-original-total="'.($totalCost + $discountValue).'"' : '' !!}>
                                             {{ number_format($totalCost / $currency->cost, 2, '.', '') }} {{ $currency->name }}
                                         </span>
                                     </div>

                                     <button class="reserve-button w-100 py-3 rounded-3" onclick="proceedToCheckout(); @if(session('applied_coupon')) appliedDiscount = {{ $discountValue }}; document.getElementById('coupon_code').value = '{{ session('applied_coupon.code') }}'; @endif">
                                         إتمام الطلب
                                     </button>
                                 </div>
                            </div>
                        </div>
                    </div> <!-- End col-lg-4 -->
                </div> <!-- End Row -->

            </div>
        </section>
    @else
        <section class="py-5">
            <div class="container d-flex justify-content-center align-items-center" style="min-height: 50vh;">
                <div style="
                    background: linear-gradient(135deg, rgba(20, 20, 20, 0.75), rgba(30, 30, 30, 0.6));
                    backdrop-filter: blur(25px);
                    -webkit-backdrop-filter: blur(25px);
                    border: 1px solid rgba(212, 175, 55, 0.2);
                    border-radius: 20px;
                    padding: 40px 50px;
                    text-align: center;
                    max-width: 420px;
                    width: 100%;
                    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), 0 0 30px rgba(212, 175, 55, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.04);
                    animation: fadeIn 0.5s ease;
                ">
                    <div style="
                        width: 64px; height: 64px; margin: 0 auto 18px;
                        background: linear-gradient(135deg, rgba(212, 175, 55, 0.12), rgba(212, 175, 55, 0.04));
                        border-radius: 16px; display: flex; align-items: center; justify-content: center;
                        border: 1px solid rgba(212, 175, 55, 0.15);
                    ">
                        <i class="fas fa-shopping-cart" style="font-size: 26px; color: #d4af37;"></i>
                    </div>
                    <h4 style="color: #fff; font-weight: 700; font-size: 18px; margin-bottom: 8px; font-family: 'Cairo', sans-serif;">
                        {{ __('cart.no_products_in_cart') }}
                    </h4>
                    <p style="color: #888; font-size: 13px; margin-bottom: 24px; line-height: 1.6;">
                        ابدأ التسوق الآن وأضف منتجاتك المفضلة!
                    </p>
                    <a href="{{ url('/') }}" style="
                        display: inline-flex; align-items: center; gap: 8px;
                        background: linear-gradient(135deg, #d4af37, #a08320);
                        color: #000; text-decoration: none;
                        padding: 12px 32px; border-radius: 12px;
                        font-weight: 700; font-size: 14px;
                        transition: transform 0.2s, box-shadow 0.3s;
                        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.25);
                    " onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(212,175,55,0.4)'"
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(212,175,55,0.25)'">
                        <i class="fas fa-bag-shopping"></i>
                        تسوق الآن
                    </a>
                </div>
            </div>
        </section>
    @endif

    <script>
        function switchTab(event, tabId) {
            const button = event.currentTarget;
            const container = button.closest('.cart-product-details');

            // Force hide all contents
            container.querySelectorAll('.cart-tab-content').forEach(content => {
                content.classList.remove('active');
                content.style.setProperty('display', 'none', 'important');
            });

            // Deactivate buttons
            container.querySelectorAll('.cart-tab').forEach(tab => tab.classList.remove('active'));

            // Activate button
            button.classList.add('active');

            // Force show target
            const target = document.getElementById(tabId);
            if(target) {
                target.classList.add('active');
                target.style.setProperty('display', 'block', 'important');
            }
        }

        function changeImage(postId, imageUrl, thumbnailElement) {
            const mainImage = document.getElementById('main-image-' + postId);
            if (mainImage) {
                mainImage.src = imageUrl;
            }
            
            // Update active thumbnail
            if (thumbnailElement) {
                const thumbnails = thumbnailElement.closest('.product-thumbnails').querySelectorAll('.thumbnail');
                thumbnails.forEach(thumb => thumb.classList.remove('active'));
                thumbnailElement.classList.add('active');
            }
        }
        
        window.cartConfig = {
            csrfToken: '{{ csrf_token() }}',
            currencyCost: {{ $currency ? $currency->cost : 1 }},
            currencyName: '{{ $currency->name }}',
            checkCouponRoute: '{{ route("cart.check_coupon") }}',
            addOrderUrl: '{{ url("manual_pay") }}'
        };
    </script>
    <script src="{{ asset('js/Main/home/cart.js') }}"></script>
@endsection