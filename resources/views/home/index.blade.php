@extends('layouts.home')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/main/home/main_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/collection_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/opinion_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/home_sections.css') }}">
@endsection
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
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
    <section class="mt-5 mb-5" dir="rtl">
        <div class="container">
            <div class="row align-items-center mb-4">
                <div class="col-12 text-center">
                    <h2 class="section-title text-uppercase fw-bolder mb-0">أقسامنا</h2>
                </div>
            </div>

            @php
                $filtered_cats = $all_cats->where('cat_id', '>=', 0);
            @endphp

            @if ($filtered_cats->count() == 0)
                <div class="alert alert-info text-center py-4">
                    <h5>{{ __('home.no_categories') }}</h5>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($filtered_cats as $all_cat)
                        @php
                            $amrwaae = ['%20', ' '];
                            $titel = $all_cat->url;
                            $urlcat = str_replace($amrwaae, '-', $titel);
                            $urlcat = $urlcat . '.html';
                        @endphp
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="wow bounceInUp h-100">
                                <a href="{{ route('category', $urlcat) }}" class="text-decoration-none">
                                    {{-- تطبيق ستايل كروت المنتجات (Dark/Gold) على الأقسام --}}
                                    <div class="product-card-login-style h-100">
                                        <div class="product-img-wrapper" style="height: 220px; padding: 0;">
                                            <!-- [تعليق عربي] تحميل الصور الكسول للأقسام السفلية (Safe Optimization) -->
                                            @if($all_cat->img)
                                                <img src="{{ url('imgs/cats', $all_cat->img) }}" alt="{{ $all_cat->name ?? __('home.category_alt') }}"
                                                    class="product-img" loading="lazy" decoding="async">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center h-100" style="background: linear-gradient(135deg, #1a1a2e, #16213e);">
                                                    <i class="fas fa-folder-open" style="font-size: 4rem; color: rgba(212, 175, 55, 0.4);"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="p-3 text-center">
                                            <h6 class="product-title mb-0"
                                                style="height: auto; -webkit-line-clamp: 1; line-clamp: 1;">
                                                {{ $all_cat->name ?? 'Category' }}
                                            </h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        @if ($loop->iteration % 4 == 0 && !$loop->last)
                            <div class="w-100"></div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- all cats --}}
    <!-- Best Sellers Section -->
    <x-products-slider :products="$best_sellers" />

    {{-- الكوليكشن --}}
    @foreach ($collections as $collection)
        <section class="S4_home py-5" dir="rtl">
            <div class="container">
                <div class="row align-items-center mb-4 centered-header-row position-relative">
                    {{-- إزالة "WOLF STATION" من العنوان لعرضه باللغة العربية فقط وتوسيطه --}}
                    <div class="col-12 text-center">
                        <h2 class="section-title text-uppercase fw-bolder mb-0">
                            {{ str_replace(['WOLF STATION -', 'WOLF STATION', '- WOLF STATION', '- wolf station', 'wolf station', ' - '], '', $collection->title) }}
                        </h2>
                    </div>
                    {{-- نقل أسهم السلايدر إلى الجهة اليسرى --}}
                    <div class="position-absolute start-0 w-auto d-flex align-items-center"
                        style="z-index: 10; height: 100%; padding-left: 15px; left: 0;">
                        <div class="slider-arrows d-inline-flex gap-3">
                            <button class="arrow-btn prev-collection-{{ $collection->collection_id }}" aria-label="السابق">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                            <button class="arrow-btn next-collection-{{ $collection->collection_id }}" aria-label="التالي">
                                <i class="fa-solid fa-arrow-left"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- سلايدر الكوليكشن باستخدام Swiper --}}
                @php
                    $collection_items = [];
                    foreach ($collection_cons as $collection_con) {
                        if ($collection->collection_id == $collection_con->collection_id) {
                            foreach ($all_posts as $all_post) {
                                if ($all_post->post_id == $collection_con->post_id) {
                                    $collection_items[] = $all_post;
                                }
                            }
                        }
                    }
                @endphp

                @if (count($collection_items) > 0)
                    <div class="swiper collection-swiper swiper-overflow-fix" id="collection-{{ $collection->collection_id }}">
                        <div class="swiper-wrapper">
                            @foreach ($collection_items as $all_post)
                                @php
                                    $amrwaae = ['%20', ' '];
                                    $titel = $all_post->name;
                                    $urlpost = str_replace($amrwaae, '-', $titel);
                                    $urlpost = $urlpost . '.html';
                                @endphp

                                <div class="swiper-slide h-auto">
                                    <div class="product-card-login-style h-100 d-flex flex-column">
                                        <!-- Image Container -->
                                        <a href="{{ route('product', $urlpost) }}"
                                            class="product-img-wrapper position-relative d-block overflow-hidden">
                                            <!-- [تعليق عربي] إضافة فك التشفير غير المتزامن لصور الكوليكشن المتأخرة -->
                                            <img src="{{ url('imgs/posts', $all_post->img) }}"
                                                alt="{{ __('home.collection_image_alt') }}" class="product-img" loading="lazy" decoding="async">

                                            @if ($all_post->shoo != 1)
                                                <div class="badge-overlay">
                                                    {{ __('home.sold_out') }}
                                                </div>
                                            @endif
                                        </a>

                                        <!-- Content -->
                                        <div class="product-content p-4 d-flex flex-column flex-grow-1">

                                            <h3 class="product-title mb-2 text-center">
                                                <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                                    {{ $all_post->name }}
                                                </a>
                                            </h3>

                                            <div class="price-tag text-center mb-4">
                                                {{ number_format($all_post->le) }} <span
                                                    class="currency">{{ session('currencie_name') }}</span>
                                            </div>

                                            <div class="mt-auto">
                                                <button
                                                    onclick="addToCart({{ $all_post->post_id }}, this.closest('.product-card-login-style').querySelector('.product-img'), '{{ route('user.addcartpost', $all_post->post_id) }}')"
                                                    class="btn-login-style w-100">
                                                    <span>{{ __('home.add_to_cart') }}</span>
                                                    <i class="fa-solid fa-cart-shopping ms-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endforeach

    <!-- All Products Section Moved Up -->

    <!-- Happy Customers Section -->
    <x-reviews-slider />
    {{-- @formatter:off --}}
    <!-- [تعليق عربي] إضافة تأخير (defer) للسكريبتات غير الضرورية فوراً لعدم إعاقة أول رسمة للصفحة -->
    <script src="{{ asset('js/Main/home/main_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/collection_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/opinion_slider.js') }}" defer></script>
    <script src="{{ asset('js/Main/home/products_slider.js') }}" defer></script>
    {{-- @formatter:on --}}
@endsection