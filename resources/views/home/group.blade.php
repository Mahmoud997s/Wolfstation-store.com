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
            <div class="route_card d-flex align-items-center p-4 rounded-4">
                <img class="me-4 rounded-3" src="{{ url('imgs/babs', $bab->img) }}" alt="{{ $bab->name }}"
                    style="width: 120px; height: 120px; object-fit: cover;">
                <div>
                    <h1 class="mb-3 fw-bold text-dark mx-5">{{ $bab->name }}</h1>
                    <ul class="d-flex align-items-center gap-3 list-unstyled mb-0">
                        <li class="d-inline-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2"
                                href="{{ url('/') }}">{{ __('group.home') }}</a></li>
                        <li>&gt;&gt;</li>
                        @foreach ($all_cats as $all_cat)
                            @if ($all_cat->cat_id == $bab->cat_id)
                                @php
                                    $amrwaae = ['%20', ' '];
                                    $titel = $all_cat->name;
                                    $urlcat = str_replace($amrwaae, '-', $titel);
                                    $urlcat = $urlcat . '.html';
                                @endphp
                                <li class="d-inline-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2"
                                        href="{{ route('category', $urlcat) }}">{{ $all_cat->name }}</a></li>
                                <li>&gt;&gt;</li>
                            @endif
                        @endforeach
                        <li class="d-inline-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2"
                                href="#">{{ $bab->name }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="products S4_home">
        <div class="container">
            <div class="row mb-4">
                <div class="products-search-bar">
                    <input type="text" class="products-search-input"
                        placeholder="{{ __('sort_by.search_placeholder') }}">
                    <select class="products-sort-select" aria-label="Default select example">
                        <option selected>{{ __('sort_by.sort_by') }}</option>
                        <option value="1">{{ __('sort_by.sort_options.price') }}</option>
                        <option value="2">{{ __('sort_by.sort_options.best_selling') }}</option>
                        <option value="3">{{ __('sort_by.sort_options.top_rated') }}</option>
                    </select>
                </div>
            </div>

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
                                        {{ __('home.sold_out') }}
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

                                <!-- Sales Count (Optional - Kept from original) -->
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
        </div>
        </div>
    </section>

    <script src="{{ asset('js/Main/shared/favorite_toggle.js') }}"></script>
    <script src="{{ asset('js/Main/shared/addToCartAnimation.js') }}"></script>
@endsection
