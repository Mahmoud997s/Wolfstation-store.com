@guest
    @php
        header('Location: /user/login');
    @endphp
@endguest
@extends('layouts.home')
@section('styles')
    <link rel="stylesheet" href="{{ url('css/main/shared/intro_card.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/sort.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/addToCartAnimation.css') }}">
    <link rel="stylesheet" href="{{ url('css/main/shared/productSearch.css') }}">
@endsection
@section('content')
    <section class="container p-3 d-flex justify-content-center">
        <img width="1200px" height="450px" src="{{ url('homecss/img/catt_1.webp') }}" alt="">
    </section>
    <section class="py-5">
        <div class="container">
            <div class="route_card d-flex align-items-center p-4 rounded-4">
                <img class="me-4 rounded-3" src="{{ asset('imgs/fav/fav_intro.png') }}" alt="fav">
                <div>
                    <h1 class="mb-3 fw-bold text-dark mx-5">{{ __('fav.title') }}</h1>
                    <ul class="d-flex align-items-center gap-3 list-unstyled mb-0">
                        <li class="d-inline-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2"
                                href="{{ url('/') }}">{{ __('fav.home') }}</a></li>
                        <li>&gt;&gt;</li>
                        <li class="d-inple-flex"><a class="text-decoration-none fw-medium px-3 py-1 rounded-2"
                                href="#">{{ __('fav.title') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @if ($fav_count >= 1)
        <section class="products S4_home">
            <div class="container">
                <div class="row mb-4">
                    <div class="products-search-bar">
                        <input type="text" class="products-search-input"
                            placeholder="{{ __('sort_by.search_placeholder') }}">
                        <select class="products-sort-select" aria-label="Default select example">
                            <option value="">{{ __('sort_by.sort_by') }}</option>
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
                    @foreach ($posts as $post)
                        @if ($counter % 4 == 0)
                            <div class="row g-4 mb-4">
                        @endif

                        @php
                            $amrwaae = ['%20', ' '];
                            $titel = $post->name;
                            $urlpost = str_replace($amrwaae, '-', $titel);
                            $urlpost = $urlpost . '.html';
                        @endphp

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                            <div class="product-card-login-style h-100 d-flex flex-column" data-name="{{ strtolower($post->name) }}"
                                data-category="{{ strtolower($post->category->name ?? '') }}">
                                <!-- Image Container -->
                                <div class="product-img-wrapper position-relative d-block overflow-hidden">
                                    <a href="{{ route('product', $urlpost) }}" class="d-block w-100 h-100">
                                        <img src="{{ url('imgs/posts', $post->img) }}" alt="{{ $post->name }}"
                                            loading="lazy" class="product-img w-100 h-100 object-fit-cover"
                                            data-product-id="{{ $post->post_id }}">
                                    </a>

                                    <!-- Badges & Overlays -->
                                    @if ($post->is_active != 1)
                                        <div class="badge-overlay">
                                            {{ __('home.sold_out') }}
                                        </div>
                                    @endif

                                    <!-- Favorite Button Overlay -->
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        @auth
                                            <button data-post-id="{{ $post->post_id }}"
                                                data-is-liked="{{ $post->is_like ? 'true' : 'false' }}"
                                                class="btn btn-sm btn-light rounded-circle shadow-sm favorite-btn heart @if ($post->is_like) active @endif"
                                                title="{{ $post->is_like ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                                                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                @if ($post->is_like)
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
                                    @if ($post->category)
                                        <div class="text-muted small mb-1 text-center">
                                            {{ $post->category->name }}
                                        </div>
                                    @endif

                                    <!-- Title -->
                                    <h3 class="product-title mb-2 text-center">
                                        <a href="{{ route('product', $urlpost) }}"
                                            class="text-decoration-none text-white">
                                            {{ $post->name }}
                                        </a>
                                    </h3>

                                    <!-- Price -->
                                    <div class="price-tag text-center mb-4">
                                        {{ $post->converted_price }}
                                        <span class="currency">{{ session('currencie_name') }}</span>
                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-auto">
                                        @if ($post->is_active != 1)
                                            <button class="btn btn-secondary w-100" disabled>
                                                <i class="fas fa-ban me-2"></i>
                                                نفذت الكمية
                                            </button>
                                        @else
                                            <button
                                                @auth onclick="addToCart({{ $post->post_id }}, this.closest('.product-card-login-style').querySelector('.product-img'), '{{ route('cart.store') }}')" 
                                            @else onclick="window.location.href='{{ route('user.login') }}'" @endauth
                                                class="btn-login-style w-100" data-post-id="{{ $post->post_id }}">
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
@else
    <div class="user_packeges">
        <div class="alert alert-danger" role="alert">
            {{ __('fav.no_products') }}
        </div>
    </div>
    @endif

    <script src="{{ asset('js/Main/shared/favorite_toggle.js') }}"></script>
    <script src="{{ asset('js/Main/shared/addToCartAnimation.js') }}"></script>
    <script src="{{ asset('js/Main/shared/productSearch.js') }}"></script>
@endsection
