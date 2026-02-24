@extends('layouts.home')

@section('styles')
    <link rel="stylesheet" href="{{ url('css/main/shared/intro_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/product.css') }}">
    <style>
        body.dark_mode .product-container {
            background-color: rgba(255, 255, 255, 0.02) !important;
            border: 1px solid rgba(212, 175, 55, 0.15) !important;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border-radius: 20px !important;
        }

        body.dark_mode .reserve-button {
            background: linear-gradient(135deg, #d4af37, #aa8318) !important;
            border: none !important;
            color: #000 !important;
            font-weight: 800 !important;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        body.dark_mode .product-tab.active {
            color: #d4af37 !important;
            border-bottom-color: #d4af37 !important;
        }

        body.dark_mode .option-checkbox-input:checked + .option-checkbox-label {
            background: rgba(212, 175, 55, 0.1) !important;
            border-color: #d4af37 !important;
            color: #d4af37 !important;
        }

        body.dark_mode .price-summary-box {
            background: rgba(255, 255, 255, 0.02) !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
        }
    </style>
@endsection

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="route_card d-flex align-items-center p-4 rounded-4 luxury-intro-card">
                <div class="intro-icon-box me-lg-5 me-4 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <div class="intro-text-content">
                    <h1 class="mb-1 fw-bold text-white">{{ $post->name }}</h1>
                    <p class="intro-text mb-2 text-white-50">معاينة المنتج - تفاصيل كاملة</p>
                    <ul class="d-flex align-items-center gap-2 list-unstyled mb-0 breadcrumb-luxury">
                        <li><a href="{{ url('/') }}">الرئيسية</a></li>
                        <li class="separator">/</li>
                        <li class="current">المنتج</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="product_page py-5">
        <div class="container">
            @php
                $mainImage = $post->img;
                $hasMainImage = !empty($post->img);

                if (!$hasMainImage && $post->imgposts && $post->imgposts->count() > 0) {
                    $mainImage = $post->imgposts->first()->img;
                    $mainImagePath = url('imgs/imgposts', $mainImage);
                } else {
                    $mainImagePath = url('imgs/posts', $mainImage);
                }
            @endphp

            <div class="product-container">
                @auth
                    <button type="button" class="add-to-cart-btn" style="margin: 20px 0 0 20px;"
                        onclick="addToCart({{ $post->post_id }})">
                        <i class="fas fa-cart-plus"></i>
                        إضافة إلى السلة
                    </button>
                @else
                    <a href="{{ route('login') }}" class="add-to-cart-btn" style="margin: 20px 0 0 20px;">
                        <i class="fas fa-sign-in-alt"></i>
                        تسجيل الدخول للإضافة
                    </a>
                @endauth

                <div class="product-layout">
                    <div>
                        <div class="product-image">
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

                    <div class="product-details">
                        <div class="product-tabs">
                            <button class="product-tab active" onclick="switchTab(event, 'details')">
                                التفاصيل
                            </button>
                            <button class="product-tab" onclick="switchTab(event, 'description')">
                                الوصف
                            </button>
                            <button class="product-tab" onclick="switchTab(event, 'rating')">
                                التقييمات
                            </button>
                        </div>

                        <div id="details" class="product-tab-content active">
                            <h2 class="product-name">{{ $post->name }}</h2>
                            @if ($post->sales_count > 0)
                                <div
                                    style="font-size: 14px; color: #FFA500; margin: -15px 0 20px 0; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-fire"></i>
                                    <span>تم الشراء {{ $post->sales_count }} مرة خلال الـ 24 ساعة الماضية</span>
                                </div>
                            @endif

                            @if ($hasPrices && !$hasOptions)
                                <div class="product-price-display">
                                    {{ number_format($post->cost / $currencyCost, 2, '.', '') }}
                                    {{ $currencyName }}
                                </div>
                            @endif

                            @if ($hasOptions)
                                <div class="options-section">
                                    @foreach ($options as $option)
                                        <div class="option-group" 
                                             data-option-id="{{ $option->id }}"
                                             data-depends-on="{{ $option->depends_on_option_id }}"
                                             data-depends-value="{{ $option->depends_on_value }}">
                                            <label class="option-label">{{ $option->name }}</label>

                                            @if ($option->type === 'options')
                                                <div class="option-checkbox-group">
                                                    @foreach ($option->options as $optionItem)
                                                        <div class="option-checkbox-item">
                                                            <input type="checkbox" class="option-checkbox-input option-price-checkbox"
                                                                id="option-{{ $optionItem->id }}" data-price="{{ $optionItem->price }}"
                                                                onchange="calculateTotal()">
                                                            <label class="option-checkbox-label" for="option-{{ $optionItem->id }}">
                                                                <span>{{ $optionItem->name }}</span>
                                                                <span class="option-price">
                                                                    +{{ number_format($optionItem->price / $currencyCost, 2, '.', '') }}
                                                                    {{ $currencyName }}
                                                                </span>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @elseif ($option->type === 'input')
                                                @foreach ($option->inputs as $input)
                                                    <input type="text" class="form-input custom-option-input"
                                                        placeholder="{{ $input->name }}" data-option-id="{{ $option->id }}"
                                                        data-input-id="{{ $input->id }}" data-input-name="{{ $input->name }}" name="input_{{ $input->id }}">
                                                @endforeach
                                            @elseif ($option->type === 'select')
                                                <div class="option-checkbox-group">
                                                    @foreach ($option->selects as $select)
                                                        <div class="option-checkbox-item">
                                                            <input type="checkbox" class="option-checkbox-input custom-option-select"
                                                                id="select-{{ $select->id }}" data-option-id="{{ $option->id }}"
                                                                data-option-name="{{ $option->name }}"
                                                                data-select-id="{{ $select->id }}" data-name="{{ $select->name }}"
                                                                name="select_{{ $select->id }}">
                                                            <label class="option-checkbox-label" for="select-{{ $select->id }}">
                                                                <span>{{ $select->name }}</span>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach

                                    @php
                                        $hasPricedOptions = $options->contains(function ($option) {
                                            return $option->type === 'options' && $option->options->count() > 0;
                                        });
                                    @endphp

                                    @if ($hasPricedOptions)
                                        <div class="price-summary-box">
                                            <div class="price-summary-label">السعر الإجمالي:</div>
                                            <div class="price-summary-amount" id="total-price">
                                                0.00 {{ $currencyName }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if ($hasPrices || $hasOptions)
                                <button type="button" class="reserve-button" onclick="addToCart({{ $post->post_id }})">
                                    <i class="fas fa-cart-plus me-2"></i>
                                    إضافة إلى السلة
                                </button>
                            @else
                                <div class="unavailable-message">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    المنتج غير متوفر حالياً
                                </div>
                            @endif
                        </div>

                        <div id="description" class="product-tab-content">
                            <div class="description-content">
                                {!! $post->text !!}
                            </div>
                        </div>

                        <div id="rating" class="product-tab-content">
                            <div class="description-content">
                                <p class="text-center text-muted">قريباً... سيتم إضافة التقييمات</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        const productConfig = {
            currencyCost: {{ $currencyCost }},
            currencyName: '{{ $currencyName }}',
            cartStoreRoute: '{{ route('cart.store') }}',
            csrfToken: '{{ csrf_token() }}',
            loginRoute: '{{ route("user.login") }}',
            registerRoute: '{{ route("user.register") }}'
        };

        // وظيفة "احجز الآن" تقوم بإضافة المنتج للسلة ثم تحويل المستخدم لصفحة الدفع مباشرة
        // [ملاحظة] - تم الاحتفاظ بها هنا لأنها تعتمد على @@auth PHP Directive
        function reserveNow(postId) {
            @auth
                addToCart(postId, '{{ route('orders.create_order', Auth::id()) }}');
            @else
                addToCart(postId, '{{ route('checkout') }}');
            @endauth
            }
    </script>
    <script src="{{ asset('js/Main/home/product.js') }}"></script>
@endsection