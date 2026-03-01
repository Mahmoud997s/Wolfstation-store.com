@extends('layouts.home')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/main/home/main_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/collection_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/opinion_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/home_sections.css') }}">
    <!-- Premium Dark & Gold Redesign CSS -->
    <style>
        /* General Spacing & Container */
        .premium-container {
            max-width: 1280px;
            margin: 0 auto;
        }
        .premium-section {
            padding: 90px 0;
            background-color: transparent;
        }
        @media (max-width: 768px) {
            .premium-section {
                padding: 60px 0;
            }
        }

        /* 1) Promotional Banner */
        .promo-banner {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            height: 420px;
            background: linear-gradient(135deg, rgba(16, 16, 16, 0.9), rgba(0, 0, 0, 0.95)), url('{{ asset('imgs/bg-texture.jpg') }}') center/cover;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
            margin-bottom: 20px;
        }
        .promo-banner::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.08) 0%, transparent 60%);
            pointer-events: none;
        }
        .promo-banner-content {
            position: relative;
            z-index: 2;
        }
        .promo-banner h2 {
            font-family: 'Cairo', sans-serif;
            font-size: 2.5rem;
            color: #fff;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
            margin-bottom: 20px;
            font-weight: 900;
            text-transform: uppercase;
        }
        .promo-banner p {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 30px;
        }
        .btn-premium-gold {
            background-color: #d4af37 !important;
            color: #fff !important;
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 900;
            font-size: 1.1rem;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            border: none;
            display: inline-block;
            font-family: 'Cairo', sans-serif;
        }
        .btn-premium-gold:hover {
            background-color: #b4932a !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }
        @media (max-width: 768px) {
            .promo-banner { height: 280px; }
            .promo-banner h2 { font-size: 2rem; }
            .promo-banner p { font-size: 1rem; }
        }

        /* 2) Category Cards Grid */
        .premium-cats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .premium-cat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(212, 175, 55, 0.15);
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            height: 100%;
        }
        .premium-cat-img-wrapper {
            position: relative;
            height: 210px; /* Highly optimized height for premium feel */
            overflow: hidden;
            flex-grow: 1;
        }
        .premium-cat-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            filter: brightness(0.85);
        }
        .premium-cat-info {
            background: rgba(16, 16, 16, 0.95);
            padding: 12px 10px;
            text-align: center;
            border-top: 1px solid rgba(212, 175, 55, 0.1);
            transition: background 0.3s ease;
        }
        .premium-cat-info h6 {
            color: #fff;
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Cairo', sans-serif;
            transition: color 0.3s ease;
        }
        .premium-cat-card:hover {
            transform: translateY(-8px);
            border-color: rgba(212, 175, 55, 0.6);
            box-shadow: 0 12px 30px rgba(212, 175, 55, 0.25);
        }
        .premium-cat-card:hover img {
            transform: scale(1.08);
            filter: brightness(1);
        }
        .premium-cat-card:hover .premium-cat-info {
            background: #1a1a1a;
        }
        .premium-cat-card:hover .premium-cat-info h6 {
            color: #D4AF37;
        }
        @media (max-width: 991px) {
            .premium-cats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 575px) {
            .premium-cats-grid { grid-template-columns: 1fr; }
        }

        /* 3) Why Choose Us Section */
        .why-choose-us {
            background: rgba(255, 255, 255, 0.01);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            border-color: rgba(212, 175, 55, 0.3);
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.05);
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #D4AF37;
            margin-bottom: 15px;
            display: inline-block;
        }
        .feature-card h4 {
            color: #fff;
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .feature-card p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }
        @media (max-width: 991px) {
            .features-grid { grid-template-columns: repeat(2, 1fr); gap: 15px;}
        }

        /* 4) Featured Collections Header & Grid */
        .collection-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .collection-header h2 {
            font-size: 1.8rem;
            color: #fff;
            margin: 0;
            font-weight: 800;
        }
        .btn-view-all {
            color: #D4AF37;
            font-size: 1rem;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .btn-view-all:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);
        }
        .premium-products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        @media (max-width: 1199px) {
            .premium-products-grid { grid-template-columns: repeat(3, 1fr); }
            /* إخفاء العنصر الرابع في الشاشات الأصغر للحفاظ على التناسق إن أردنا، ولكن الشبكة تتسع لـ 3 */
        }
        @media (max-width: 991px) {
            .premium-products-grid { grid-template-columns: repeat(2, 1fr); }
            .collection-header h2 { font-size: 1.4rem; }
        }
        @media (max-width: 575px) {
            .premium-products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        }

        /* 5) Pre-footer CTA Sections */
        .pre-footer-cta {
            background: linear-gradient(0deg, rgba(0,0,0,0.9) 0%, rgba(15,15,15,0.8) 100%), url('{{ asset('imgs/bg-cta.jpg') }}') center/cover;
            padding: 100px 0;
            text-align: center;
            border-top: 1px solid rgba(212, 175, 55, 0.1);
            position: relative;
        }
        .pre-footer-cta h2 {
            font-size: 2.8rem;
            color: #fff;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .pre-footer-cta p {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 700px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }
        @media (max-width: 768px) {
            .pre-footer-cta { padding: 60px 20px; }
            .pre-footer-cta h2 { font-size: 2rem; }
            .pre-footer-cta p { font-size: 1rem; }
        }
    </style>
@endsection

@section('content')
    {{-- main slider --}}
    <section class="hero-slider-section">
        <div class="swiper mySwiper" id="slider_1">
            <div class="swiper-wrapper">
                @foreach ($Bannars as $Bannar)
                    @if ($Bannar->img != null)
                        <div class="swiper-slide">
                            <a href="{{ $Bannar->link }}">
                                <!-- [تعليق عربي] أول صورة سريعة لتحسين LCP، الباقي lazy load (Safe Optimization) -->
                                <img src="{{ asset('imgs/Bannars/' . $Bannar->img) }}" alt="{{ $Bannar->describe ?? 'بانر' }}" {!! $loop->first ? 'decoding="async"' : 'loading="lazy" decoding="async"' !!}>
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- [1] Promotional Banner Section -->
    <section class="promo-banner mt-0" dir="rtl">
        <div class="promo-banner-content container premium-container">
            <h2 class="section-title">ارتقِ بتجربتك الرقمية</h2>
            <p>احصل على أفضل الاشتراكات والخدمات المميزة بأسعار لا تقبل المنافسة مع دعم فني على مدار الساعة.</p>
            <a href="{{ route('category', 'all') }}" class="btn-premium-gold">تصفح العروض الآن</a>
        </div>
    </section>
    <!-- [2] Premium Category Cards Section -->
    <section class="premium-section mt-5" dir="rtl">
        <div class="container premium-container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title text-uppercase fw-bolder mb-2" style="color: #fff; font-size: 2.5rem;">أقسامنا المميزة</h2>
                    <div style="width: 80px; height: 3px; background: #D4AF37; margin: 0 auto; border-radius: 2px;"></div>
                </div>
            </div>

            @php
                $filtered_cats = $all_cats->where('cat_id', '>=', 0);
            @endphp

            @if ($filtered_cats->count() == 0)
                <div class="alert alert-info text-center py-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(212,175,255,0.1); color: #fff;">
                    <h5>{{ __('home.no_categories') }}</h5>
                </div>
            @else
                <div class="premium-cats-grid">
                    @foreach ($filtered_cats as $all_cat)
                        @php
                            $amrwaae = ['%20', ' '];
                            $titel = $all_cat->url;
                            $urlcat = str_replace($amrwaae, '-', $titel);
                            $urlcat = $urlcat . '.html';
                        @endphp
                        <a href="{{ route('category', $urlcat) }}" class="premium-cat-card h-100">
                            <div class="premium-cat-img-wrapper">
                                @if($all_cat->img)
                                    <img src="{{ url('imgs/cats', $all_cat->img) }}" alt="{{ $all_cat->name ?? __('home.category_alt') }}" loading="lazy" decoding="async">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100" style="background: #1a1a1a;">
                                        <i class="fas fa-folder-open" style="font-size: 3rem; color: #D4AF37;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="premium-cat-info">
                                <h6>{{ $all_cat->name ?? 'Category' }}</h6>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- all cats --}}
    <!-- Best Sellers Section -->
    <x-products-slider :products="$best_sellers" />

    <!-- [3] Why Choose Us Section -->
    <section class="premium-section why-choose-us" dir="rtl">
        <div class="container premium-container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title text-uppercase fw-bolder mb-2" style="color: #fff; font-size: 2rem;">لماذا تختارنا؟</h2>
                    <p style="color: rgba(255,255,255,0.6);">نحن نوفر لك الجودة، الأمان، والسرعة في مكان واحد</p>
                </div>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h4>تفعيل فوري</h4>
                    <p>يتم البدء في تنفيذ طلبك فور إتمام عملية الدفع مباشرة بدون انتظار.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <h4>دعم فني 24/7</h4>
                    <p>فريقنا المختص متاح دائماً للإجابة على استفساراتك وحل مشكلاتك.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                    <h4>ضمان حقيقي</h4>
                    <p>نقدم ضماناً كاملاً على جميع الخدمات والاشتراكات لضمان رضاك.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-tags"></i></div>
                    <h4>أفضل الأسعار</h4>
                    <p>نوفر لك اشتراكات أصلية ومميزة بأقل تكلفة ممكنة في السوق العربي.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- الكوليكشن --}}
    @foreach ($collections as $collection)
        @php
            $collection_items = $collection->posts->take(4);
        @endphp

        @if ($collection_items->count() > 0)
            <section class="home-collections premium-section py-5" dir="rtl">
                <div class="container premium-container">
                    <!-- [4] Collection Header: Title Left, View All Right -->
                    <div class="collection-header">
                        <h2>{{ str_replace(['WOLF STATION -', 'WOLF STATION', '- WOLF STATION', '- wolf station', 'wolf station', ' - '], '', $collection->title) }}</h2>
                        <a href="{{ route('category', 'all') }}" class="btn-view-all">
                            عرض الكل <i class="fa-solid fa-arrow-left ms-2" style="font-size: 0.8rem;"></i>
                        </a>
                    </div>

                    <div class="premium-products-grid">
                        @foreach ($collection_items as $all_post)
                            @php
                                $amrwaae = ['%20', ' '];
                                $titel = $all_post->name;
                                $urlpost = str_replace($amrwaae, '-', $titel);
                                $urlpost = $urlpost . '.html';

                                // Check for keywords that indicate vertical/book covers
                                $containKeywords = ['كتاب', 'كورس', 'pdf', 'poster', 'cover', 'screenshot', 'أسرار', 'دليل', 'استراتيجية'];
                                $isContain = false;
                                foreach($containKeywords as $keyword) {
                                    if (mb_stripos($all_post->name, $keyword) !== false) {
                                        $isContain = true;
                                        break;
                                    }
                                }
                            @endphp

                            <div class="product-card-login-style d-flex flex-column h-100">
                                <!-- Image Container -->
                                <a href="{{ route('product', $urlpost) }}"
                                    class="product-img-wrapper {{ $isContain ? 'is-contain' : '' }} position-relative d-block overflow-hidden">
                                    <img src="{{ url('imgs/posts', $all_post->img) }}"
                                        alt="{{ __('home.collection_image_alt') }}" class="product-img" loading="lazy" decoding="async">

                                    @if ($all_post->is_active != 1)
                                        <div class="badge-overlay">
                                            {{ __('home.sold_out') }}
                                        </div>
                                    @endif
                                </a>

                                <!-- Content -->
                                <div class="product-content p-3 d-flex flex-column flex-grow-1">
                                    <h3 class="product-title mb-2 text-center" style="font-size: 1.1rem; min-height: 2.4em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                            {{ $all_post->name }}
                                        </a>
                                    </h3>

                                    @if(!empty($all_post->ask))
                                        <div class="product-subtitle text-center mb-2" style="font-size: 0.85rem; color: rgba(255,255,255,0.5);">
                                            {{ $all_post->ask }}
                                        </div>
                                    @endif

                                    <div class="price-tag text-center mt-auto" dir="ltr">
                                        @if($all_post->old_price)
                                            <span class="old-price">{{ $all_post->converted_old_price }}</span>
                                        @endif
                                        <span class="price-amount" style="color: #D4AF37;">{{ $all_post->converted_price }}</span> 
                                        <span class="currency" style="font-size: 0.8rem;">{{ session('currencie_name') }}</span>
                                    </div>

                                    <div class="mt-3">
                                        <button
                                            onclick="addToCart({{ $all_post->post_id }}, this.closest('.product-card-login-style').querySelector('.product-img'), '{{ route('user.addcartpost', $all_post->post_id) }}')"
                                            class="btn-login-style w-100 py-2" style="font-size: 0.9rem;">
                                            <span>{{ __('home.add_to_cart') }}</span>
                                            <i class="fa-solid fa-cart-shopping ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endforeach

    <!-- [5] Full-width CTA Section Before Footer -->
    <section class="pre-footer-cta mt-5" dir="rtl">
        <div class="container premium-container">
            <h2>انضم إلى آلاف العملاء الراضين</h2>
            <p>ابدأ رحلتك اليوم واحصل على اشتراكاتك المفضلة بأعلى جودة وأفضل سعر في الوطن العربي.</p>
            <a href="{{ route('user.register') }}" class="btn-premium-gold" style="padding: 15px 50px; font-size: 1.2rem;">سجل حسابك الآن</a>
        </div>
    </section>

    <!-- All Products Section Moved Up -->

    <!-- Happy Customers Section -->
    <x-reviews-slider />
    {{-- @formatter:off --}}
    <!-- [تعليق عربي] إضافة تأخير (defer) للسكريبتات غير الضرورية فوراً لعدم إعاقة أول رسمة للصفحة -->
    <script src="{{ asset('js/Main/home/main_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/sections_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/collection_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/opinion_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/products_slider.js') }}" defer></script>
    {{-- @formatter:on --}}
@endsection