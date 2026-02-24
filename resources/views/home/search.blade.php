@extends('layouts.home')
@section('styles')
    <link rel="stylesheet" href="{{ url('css/main/shared/intro_card.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/sort.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/addToCartAnimation.css') }}">
@endsection
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="route_card d-flex align-items-center p-4 rounded-4" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                <div class="me-4 rounded-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: rgba(0,0,0,0.2);">
                    <i class="fa-solid fa-magnifying-glass fs-1 text-warning"></i>
                </div>
                <div>
                    <h1 class="mb-3 fw-bold text-white mx-5">{{ __('main.search_results', ['search' => $searchTerm]) ?? 'نتائج البحث عن: ' . $searchTerm }}</h1>
                    <ul class="d-flex align-items-center gap-3 list-unstyled mb-0 text-white-50">
                        <li class="d-inline-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2 text-white"
                                href="{{ url('/') }}">{{ __('group.home') ?? 'الرئيسية' }}</a></li>
                        <li>&gt;&gt;</li>
                        <li class="d-inline-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2 text-white"
                                href="#">{{ __('main.search') ?? 'البحث' }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="products S4_home">
        <div class="container">
            <div class="row mb-4">
                <div class="products-search-bar" style="max-width: 600px; margin: 0 auto; width: 100%;">
                    <form action="{{ route('search') }}" method="GET" class="d-flex w-100">
                        <input type="search" name="search" class="products-search-input flex-grow-1"
                            placeholder="{{ __('main.search_placeholder') ?? 'ابحث...' }}" value="{{ request('search') }}" required>
                        <button type="submit" class="btn btn-warning ms-2 shadow" style="border-radius: 8px;">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>

            @if($all_posts->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fa-solid fa-search fa-4x text-muted" style="opacity: 0.5;"></i>
                    </div>
                    <h3 class="text-white mb-3">عفواً، لا توجد نتائج تطابق كلمة "{{ $searchTerm }}".</h3>
                    <p class="text-white-50">يرجى التحقق من الكلمة المكتوبة أو اختصارها لتكون أكثر وضوحاً.</p>
                </div>

                @if(isset($suggested_posts) && $suggested_posts->isNotEmpty())
                    <div class="mt-5">
                        <div class="d-flex align-items-center mb-4 section-title-wrapper" style="gap: 15px;">
                            <h3 class="fw-bold mb-0 text-white" style="font-family: 'DinNextLTArabic', sans-serif;">{{ __('main.suggested_products') ?? 'منتجات مقترحة لك' }}</h3>
                            <div class="flex-grow-1" style="height: 1px; background: linear-gradient(90deg, rgba(255,215,0,0.5) 0%, transparent 100%);"></div>
                        </div>
                        
                        @php
                            $s_counter = 0;
                        @endphp

                        <div class="products-grid">
                            @foreach ($suggested_posts as $suggested_post)
                                @if ($s_counter % 4 == 0)
                                    <div class="row g-4 mb-4">
                                @endif

                                @php
                                    $amrwaae = ['%20', ' '];
                                    $titel = $suggested_post->name;
                                    $urlpost = str_replace($amrwaae, '-', $titel);
                                    $urlpost = $urlpost . '.html';
                                @endphp

                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                                    <div class="product-card-login-style h-100 d-flex flex-column">
                                        <!-- Image Container -->
                                        <div class="product-img-wrapper position-relative d-block overflow-hidden">
                                            <a href="{{ route('product', $urlpost) }}" class="d-block w-100 h-100">
                                                <img src="{{ url('imgs/posts', $suggested_post->img) }}" alt="{{ $suggested_post->name }}"
                                                    loading="lazy" class="product-img w-100 h-100 object-fit-cover"
                                                    data-product-id="{{ $suggested_post->post_id }}">
                                            </a>

                                            <!-- Badges & Overlays -->
                                            @if ($suggested_post->is_active != 1)
                                                <div class="badge-overlay">
                                                    {{ __('home.sold_out') ?? 'نفذت الكمية' }}
                                                </div>
                                            @endif

                                            <!-- Favorite Button Overlay -->
                                            <div class="position-absolute top-0 end-0 m-2 z-2">
                                                @auth
                                                    <button data-post-id="{{ $suggested_post->post_id }}"
                                                        data-is-liked="{{ $suggested_post->is_like ? 'true' : 'false' }}"
                                                        class="btn btn-sm btn-light rounded-circle shadow-sm favorite-btn heart @if ($suggested_post->is_like) active @endif"
                                                        title="{{ $suggested_post->is_like ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                        @if ($suggested_post->is_like)
                                                            <i class="fas fa-heart text-danger"></i>
                                                        @else
                                                            <i class="fa-regular fa-heart text-dark"></i>
                                                        @endif
                                                    </button>
                                                @else
                                                    <button onclick="window.location.href='{{ route('user.login') }}'"
                                                        class="btn btn-sm btn-light rounded-circle shadow-sm"
                                                        title="تسجيل الدخول لإضافة المفضلة"
                                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fa-regular fa-heart text-dark"></i>
                                                    </button>
                                                @endauth
                                            </div>
                                        </div>

                                        <!-- Content -->
                                        <div class="product-content p-4 d-flex flex-column flex-grow-1">
                                            <!-- Category -->
                                            @if ($suggested_post->category)
                                                <div class="text-muted small mb-1 text-center">
                                                    {{ $suggested_post->category->name }}
                                                </div>
                                            @endif

                                            <!-- Title -->
                                            <h3 class="product-title mb-2 text-center">
                                                <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                                    {{ $suggested_post->name }}
                                                </a>
                                            </h3>

                                            <!-- Sales Count-->
                                            @if ($suggested_post->sales_count > 0)
                                                <div class="text-center mb-2" style="font-size: 11px; color: #FFA500; font-weight: bold;">
                                                    <i class="fa-solid fa-fire me-1"></i>
                                                    <span>تم الشراء {{ $suggested_post->sales_count }} مرة</span>
                                                </div>
                                            @endif

                                            <!-- Price -->
                                            <div class="price-tag text-center mb-4">
                                                {{ $suggested_post->converted_price }}
                                                <span class="currency">{{ session('currencie_name') }}</span>
                                            </div>

                                            <!-- Actions -->
                                            <div class="mt-auto">
                                                @if ($suggested_post->is_active != 1)
                                                    <button class="btn btn-secondary w-100" disabled>
                                                        <i class="fas fa-ban me-2"></i>
                                                        نفذت الكمية
                                                    </button>
                                                @else
                                                    <button
                                                        @auth onclick="addToCart({{ $suggested_post->post_id }}, this.closest('.product-card-login-style').querySelector('.product-img'), '{{ route('cart.store') }}')" 
                                                        @else onclick="window.location.href='{{ route('user.login') }}'" @endauth
                                                        class="btn-login-style w-100"
                                                        data-post-id="{{ $suggested_post->post_id }}">
                                                        <span>أضف للسلة</span>
                                                        <i class="fa-solid fa-cart-shopping ms-2"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @php
                                    $s_counter++;
                                @endphp

                                @if ($s_counter % 4 == 0 || $loop->last)
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                @php
                    $counter = 0;
                @endphp

                <div class="products-grid">
                    @foreach ($all_posts as $all_post)
                        @if ($counter % 4 == 0)
                            <div class="row g-4 mb-4">
                        @endif

                        @php
                            $amrwaae = ['%20', ' '];
                            $titel = $all_post->name;
                            $urlpost = str_replace($amrwaae, '-', $titel);
                            $urlpost = $urlpost . '.html';
                        @endphp

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                            <div class="product-card-login-style h-100 d-flex flex-column">
                                <!-- Image Container -->
                                <div class="product-img-wrapper position-relative d-block overflow-hidden">
                                    <a href="{{ route('product', $urlpost) }}" class="d-block w-100 h-100">
                                        <img src="{{ url('imgs/posts', $all_post->img) }}" alt="{{ $all_post->name }}"
                                            loading="lazy" class="product-img w-100 h-100 object-fit-cover"
                                            data-product-id="{{ $all_post->post_id }}">
                                    </a>

                                    <!-- Badges & Overlays -->
                                    @if ($all_post->is_active != 1)
                                        <div class="badge-overlay">
                                            {{ __('home.sold_out') ?? 'نفذت الكمية' }}
                                        </div>
                                    @endif

                                    <!-- Favorite Button Overlay -->
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        @auth
                                            <button data-post-id="{{ $all_post->post_id }}"
                                                data-is-liked="{{ $all_post->is_like ? 'true' : 'false' }}"
                                                class="btn btn-sm btn-light rounded-circle shadow-sm favorite-btn heart @if ($all_post->is_like) active @endif"
                                                title="{{ $all_post->is_like ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                                                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                @if ($all_post->is_like)
                                                    <i class="fas fa-heart text-danger"></i>
                                                @else
                                                    <i class="fa-regular fa-heart text-dark"></i>
                                                @endif
                                            </button>
                                        @else
                                            <button onclick="window.location.href='{{ route('user.login') }}'"
                                                class="btn btn-sm btn-light rounded-circle shadow-sm"
                                                title="تسجيل الدخول لإضافة المفضلة"
                                                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fa-regular fa-heart text-dark"></i>
                                            </button>
                                        @endauth
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="product-content p-4 d-flex flex-column flex-grow-1">
                                    <!-- Category -->
                                    @if ($all_post->category)
                                        <div class="text-muted small mb-1 text-center">
                                            {{ $all_post->category->name }}
                                        </div>
                                    @endif

                                    <!-- Title -->
                                    <h3 class="product-title mb-2 text-center">
                                        <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                            {{ $all_post->name }}
                                        </a>
                                    </h3>

                                    <!-- Sales Count-->
                                    @if ($all_post->sales_count > 0)
                                        <div class="text-center mb-2" style="font-size: 11px; color: #FFA500; font-weight: bold;">
                                            <i class="fa-solid fa-fire me-1"></i>
                                            <span>تم الشراء {{ $all_post->sales_count }} مرة</span>
                                        </div>
                                    @endif

                                    <!-- Price -->
                                    <div class="price-tag text-center mb-4">
                                        {{ $all_post->converted_price }}
                                        <span class="currency">{{ session('currencie_name') }}</span>
                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-auto">
                                        @if ($all_post->is_active != 1)
                                            <button class="btn btn-secondary w-100" disabled>
                                                <i class="fas fa-ban me-2"></i>
                                                نفذت الكمية
                                            </button>
                                        @else
                                            <button
                                                @auth onclick="addToCart({{ $all_post->post_id }}, this.closest('.product-card-login-style').querySelector('.product-img'), '{{ route('cart.store') }}')" 
                                                @else onclick="window.location.href='{{ route('user.login') }}'" @endauth
                                                class="btn-login-style w-100"
                                                data-post-id="{{ $all_post->post_id }}">
                                                <span>أضف للسلة</span>
                                                <i class="fa-solid fa-cart-shopping ms-2"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                            $counter++;
                        @endphp

                        @if ($counter % 4 == 0 || $loop->last)
                            </div>
                        @endif
                    @endforeach
                    
                    {{-- Pagination --}}
                    <div class="col-12 mt-5 mb-5 d-flex justify-content-center" style="width: 100%; overflow-x: auto;">
                        {{ $all_posts->appends(['search' => $searchTerm])->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            @endif
        </div>
    </section>

    <script src="{{ asset('js/Main/shared/favorite_toggle.js') }}"></script>
    <script src="{{ asset('js/Main/shared/addToCartAnimation.js') }}"></script>
@endsection
