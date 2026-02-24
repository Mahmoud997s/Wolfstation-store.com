@props(['products'])

<section class="all-products-section py-5" dir="rtl">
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
                        @endphp
                        <div class="swiper-slide h-auto">
                            <div class="product-card-login-style h-100 d-flex flex-column">
                                <!-- Image Container -->
                                <a href="{{ route('product', $urlpost) }}"
                                    class="product-img-wrapper position-relative d-block overflow-hidden">
                                    <!-- [تعليق عربي] إضافة فك التشفير غير المتزامن (Safe Optimization) -->
                                    <img src="{{ url('imgs/posts', $product->img) }}" alt="{{ $product->name }}"
                                        class="product-img" loading="lazy" decoding="async">

                                    @if ($product->shoo != 1)
                                        <div class="badge-overlay">
                                            {{ __('home.sold_out') }}
                                        </div>
                                    @endif
                                </a>

                                <!-- Content -->
                                <div class="product-content p-4 d-flex flex-column flex-grow-1">

                                    <h3 class="product-title mb-2 text-center">
                                        <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    <div class="price-tag text-center mb-4">
                                        <span dir="ltr">{{ number_format($product->le) }} {{ session('currencie_name') }}</span>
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