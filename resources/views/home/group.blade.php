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
            <!-- تعليق عربي: استخدام الحاوية الزجاجية (Glassmorphism) لضمان اتساق التصميم وسهولة القراءة -->
            <div class="glass-panel d-flex align-items-center p-4 mb-5 mx-auto" style="max-width: 900px; border-radius: 20px; border: 1px solid rgba(212, 175, 55, 0.3); background: rgba(0, 0, 0, 0.4); box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
                <!-- البرواز الزجاجي للصورة -->
                <div class="glass-panel p-2" style="border-radius: 15px; border: 1px solid rgba(212, 175, 55, 0.3); background: rgba(20, 20, 20, 0.6); box-shadow: 0 5px 15px rgba(0,0,0,0.3); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px);">
                    <img class="rounded-3" src="{{ url('imgs/babs', $bab->img) }}" alt="{{ $bab->name }}"
                        style="width: 120px; height: 120px; object-fit: cover;">
                </div>
                
                <!-- مسافة 3 بكسل تماماً بين برواز الصورة والكلام -->
                <div class="flex-grow-1" style="margin-inline-start: 3px; padding-right: 15px;">
                    <h1 class="mb-3 fw-bold text-white">{{ $bab->name }}</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="d-flex align-items-center gap-3 list-unstyled mb-0 breadcrumb">
                            <li class="breadcrumb-item"><a class="text-decoration-none fw-medium"
                                    href="{{ url('/') }}">{{ __('group.home') }}</a></li>
                            <li class="text-white opacity-50">></li>
                            @foreach ($all_cats as $all_cat)
                                @if ($all_cat->cat_id == $bab->cat_id)
                                    @php
                                        $amrwaae = ['%20', ' '];
                                        $titel = $all_cat->name;
                                        $urlcat = str_replace($amrwaae, '-', $titel);
                                        $urlcat = $urlcat . '.html';
                                    @endphp
                                    <li class="breadcrumb-item"><a class="text-decoration-none fw-medium"
                                            href="{{ route('category', $urlcat) }}">{{ $all_cat->name }}</a></li>
                                    <li class="text-white opacity-50">></li>
                                @endif
                            @endforeach
                            <li class="breadcrumb-item active text-gold" aria-current="page">
                                {{ $bab->name }}
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="products S4_home">
        <div class="container">
            <div class="row mb-5 justify-content-center">
                <!-- سيرش زجاجي طاير بدون خلفية للكونتينر الأساسي -->
                <div class="products-search-bar w-100" style="background: transparent; box-shadow: none; border: none; padding: 0; justify-content: center; gap: 15px;">
                    <input type="text" class="products-search-input"
                        placeholder="{{ __('sort_by.search_placeholder') }}"
                        style="max-width: 500px; padding: 15px 25px; border-radius: 50px; border: 1px solid rgba(212, 175, 55, 0.4); background: rgba(20, 20, 20, 0.7); box-shadow: 0 10px 30px rgba(0,0,0,0.4); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); color: #fff;">
                    
                    <select class="products-sort-select text-gold" aria-label="Default select example"
                        style="width: auto; min-width: 200px; padding: 15px 25px; border-radius: 50px; border: 1px solid rgba(212, 175, 55, 0.4); background: rgba(20, 20, 20, 0.7); box-shadow: 0 10px 30px rgba(0,0,0,0.4); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); font-weight: 600; cursor: pointer;">
                        <option selected style="background: #111; color: #fff;">{{ __('sort_by.sort_by') }}</option>
                        <option value="1" style="background: #111; color: #fff;">{{ __('sort_by.sort_options.price') }}</option>
                        <option value="2" style="background: #111; color: #fff;">{{ __('sort_by.sort_options.best_selling') }}</option>
                        <option value="3" style="background: #111; color: #fff;">{{ __('sort_by.sort_options.top_rated') }}</option>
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
                                        loading="lazy" class="product-img w-100 h-100"
                                        data-product-id="{{ $all_post->post_id }}">
                                </a>

                                <!-- Quick Actions -->
                                <div class="quick-actions">
                                    <button class="quick-action-btn {{ $all_post->is_like ? 'active' : '' }}" 
                                            onclick="addToFav('{{ route('user.addfavtpost', $all_post->post_id) }}', {{ $all_post->post_id }})"
                                            title="إضافة للمفضلة">
                                        <i class="{{ $all_post->is_like ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                    </button>
                                    <button class="quick-action-btn" 
                                            onclick="addToCart('{{ route('user.addcartpost', $all_post->post_id) }}', {{ $all_post->post_id }})"
                                            title="أضف للسلة">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>

                                <!-- Badges & Overlays -->
                                @if ($all_post->is_active != 1)
                                    <div class="badge-overlay">
                                        {{ __('home.sold_out') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="product-content p-3 d-flex flex-column flex-grow-1">


                                <!-- Title -->
                                <h3 class="product-title mb-2 text-center">
                                    <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                        {{ $all_post->name }}
                                    </a>
                                </h3>

                                @if(!empty($all_post->ask))
                                    <div class="product-subtitle text-center">
                                        {{ $all_post->ask }}
                                    </div>
                                @endif

                                <!-- Sales Count -->
                                @if ($all_post->sales_count > 0)
                                    <div class="text-center mb-2" style="font-size: 11px; color: #FFA500; font-weight: bold;">
                                        <i class="fa-solid fa-fire me-1"></i>
                                        <span>تم الشراء {{ $all_post->sales_count }} مرة</span>
                                    </div>
                                @endif

                                <!-- Price -->
                                <div class="price-tag d-flex align-items-center justify-content-center gap-1" dir="ltr">
                                    <span class="price-amount">{{ $all_post->converted_price }}</span>
                                    <span class="currency" style="font-size: 0.8em;">{{ session('currencie_name') }}</span>
                                    @if($all_post->old_price)
                                        <span class="old-price ms-2">{{ $all_post->converted_old_price }} {{ session('currencie_name') }}</span>
                                    @endif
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
