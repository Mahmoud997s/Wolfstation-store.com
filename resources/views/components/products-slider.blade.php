@props(['products'])

<section class="home-best-sellers all-products-section py-5" dir="rtl">
    <div class="container">
        <!-- Section Header -->
        <div class="row align-items-center mb-4 centered-header-row position-relative">
            {{-- توسيط العنوان "الأكثر مبيعًا" --}}
            <div class="col-12 text-center">
                <h2 class="section-title text-uppercase fw-bolder mb-0">
                    الأكثر مبيعًا
                </h2>
            </div>
            {{-- نقل أسهم السلايدر إلى الجهة اليسرى --}}
            <div class="position-absolute start-0 w-auto d-flex align-items-center"
                style="z-index: 10; height: 100%; padding-left: 15px; left: 0;">
                <div class="slider-arrows d-inline-flex gap-3">
                    <button class="arrow-btn prev-product" aria-label="السابق">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    <button class="arrow-btn next-product" aria-label="التالي">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="position-relative slider-container-wrapper">
            <!-- Swiper Container -->
            <div class="swiper all-products-swiper swiper-overflow-fix">
                <div class="swiper-wrapper">
                    @php
                        $sliderProducts = $products;
                    @endphp

                    @foreach ($sliderProducts as $product)
                        @php
                            $amrwaae = ['%20', ' '];
                            $titel = $product->name;
                            $urlpost = str_replace($amrwaae, '-', $titel);
                            $urlpost = $urlpost . '.html';
                            
                            // Check for keywords that indicate vertical/book covers
                            $containKeywords = ['كتاب', 'كورس', 'pdf', 'poster', 'cover', 'screenshot', 'أسرار', 'دليل', 'استراتيجية'];
                            $isContain = false;
                            foreach($containKeywords as $keyword) {
                                if (mb_stripos($product->name, $keyword) !== false) {
                                    $isContain = true;
                                    break;
                                }
                            }
                        @endphp
                        <div class="swiper-slide h-auto">
                            <div class="product-card-login-style h-100 d-flex flex-column">
                                <!-- Image Container -->
                                <div class="product-img-wrapper {{ $isContain ? 'is-contain' : '' }} position-relative d-block overflow-hidden">
                                    <a href="{{ route('product', $urlpost) }}" class="d-block w-100 h-100">
                                        <img src="{{ url('imgs/posts', $product->img) }}" alt="{{ $product->name }}"
                                            class="product-img w-100 h-100" loading="lazy" decoding="async">
                                    </a>

                                    <!-- Quick Actions -->
                                    <div class="quick-actions">
                                        <button class="quick-action-btn {{ $product->is_like ? 'active' : '' }}" 
                                                onclick="addToFav('{{ route('user.addfavtpost', $product->post_id) }}', {{ $product->post_id }})"
                                                title="إضافة للمفضلة">
                                            <i class="{{ $product->is_like ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                        </button>
                                        <button class="quick-action-btn" 
                                                onclick="addToCart('{{ route('user.addcartpost', $product->post_id) }}', {{ $product->post_id }})"
                                                title="أضف للسلة">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                    </div>

                                    @if ($product->shoo != 1)
                                        <div class="badge-overlay">
                                            {{ __('home.sold_out') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="product-content p-3 d-flex flex-column flex-grow-1">

                                    <h3 class="product-title mb-2 text-center">
                                        <a href="{{ route('product', $urlpost) }}" class="text-white">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    @if(!empty($product->ask))
                                        <div class="product-subtitle text-center">
                                            {{ $product->ask }}
                                        </div>
                                    @endif

                                    <!-- Sales Count -->
                                    @if ($product->sales_count > 0)
                                        <div class="text-center mb-2" style="font-size: 11px; color: #FFA500; font-weight: bold;">
                                            <i class="fa-solid fa-fire me-1"></i>
                                            <span>تم الشراء {{ $product->sales_count }} مرة</span>
                                        </div>
                                    @endif

                                    <div class="price-tag d-flex align-items-center justify-content-center gap-1" dir="ltr">
                                        <span class="price-amount">{{ $product->converted_price }}</span>
                                        <span class="currency" style="font-size: 0.8em;">{{ session('currencie_name') }}</span>
                                        @if ($product->old_price)
                                            <span class="old-price ms-2">{{ $product->converted_old_price }} {{ session('currencie_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="mt-auto">
                                        <button
                                            onclick="addToCart('{{ route('user.addcartpost', $product->post_id) }}', {{ $product->post_id }})"
                                            class="btn-login-style w-100">
                                            <span>{{ __('home.add_to_cart') }}</span>
                                            <i class="fas fa-shopping-cart ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>