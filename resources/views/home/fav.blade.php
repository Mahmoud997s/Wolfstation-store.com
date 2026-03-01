@extends('layouts.home')

@section('styles')
<!-- [تعليق عربي] إضافة CSS مخصص لصفحة المفضلة الدائمة للزوار بتأثير Glassmorphism -->
<style>
    .fav-page {
        padding: 50px 0;
        min-height: 80vh;
    }
    .fav-page .glass-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(212, 175, 55, 0.22);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        padding: 24px;
        margin-bottom: 24px;
    }
    .fav-page .fav-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }
    .fav-page .fav-toolbar .search-form {
        flex: 1;
        max-width: 400px;
        position: relative;
    }
    .fav-page .fav-toolbar .search-form input {
        width: 100%;
        background: rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.3);
        color: white;
        border-radius: 30px;
        padding: 10px 45px 10px 20px;
        outline: none;
    }
    .fav-page .fav-toolbar .search-form button {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: rgba(212, 175, 55, 0.8);
    }

    /* [تعليق عربي] Grid متجاوب للكروت كبديل عن row و col */
    .fav-page .fav-grid { 
        display: grid; 
        grid-template-columns: repeat(4, minmax(0, 1fr)); 
        gap: 18px; 
    }
    @media (max-width: 992px) { .fav-page .fav-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { 
        .fav-page .fav-grid { grid-template-columns: repeat(2, 1fr); } 
        .fav-page .fav-toolbar { flex-direction: column; align-items: flex-start; }
        .fav-page .fav-toolbar .search-form { max-width: 100%; width: 100%; }
    }
    @media (max-width: 480px) { .fav-page .fav-grid { grid-template-columns: 1fr; } }

    /* [تعليق عربي] Card frame (premium) */
    .fav-page .product-card-login-style {
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 14px 40px rgba(0,0,0,.35);
        background: rgba(255,255,255,.02);
        border: 1px solid rgba(212,175,55,.18);
        display: flex;
        flex-direction: column;
        position: relative;
        height: 100%;
    }

    /* [تعليق عربي] Poster image area (توحيد أبعاد الصورة) */
    .fav-page .product-img-wrapper { 
        display: block;
        width: 100%;
        aspect-ratio: 4 / 5; 
        overflow: hidden; 
        position: relative;
    }
    .fav-page .product-img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        display: block; 
        transform: scale(1.02);
    }

    /* [تعليق عربي] Bottom black strip (content) */
    .fav-page .product-content {
        background: rgba(0,0,0,.55);
        padding: 14px 14px 16px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    /* [تعليق عربي] توحيد ارتفاع العنوان سطرين */
    .fav-page .product-title {
        min-height: 44px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-align: center;
    }

    .fav-page .price-tag {
        margin: 6px 0 12px;
        opacity: .95;
    }

    /* [تعليق عربي] Button pinned */
    .fav-page .btn-login-style {
        border-radius: 12px;
    }
    .fav-page .product-content .mt-auto {
        margin-top: auto;
    }

    /* [تعليق عربي] Sold-out badge (premium overlay) */
    .fav-page .badge-overlay {
        position: absolute;
        top: 12px;
        left: 12px; /* RTL: خليها شمال لتوازن زر remove يمين */
        padding: 6px 10px;
        border-radius: 999px;
        background: rgba(0,0,0,.55);
        border: 1px solid rgba(212,175,55,.25);
        backdrop-filter: blur(10px);
        font-size: 12px;
        z-index: 4;
    }

    /* [تعليق عربي] زر الإزالة Glass Premium دائري */
    .fav-page .btn-remove-favorite {
        position: absolute; 
        top: 12px; 
        right: 12px;
        width: 34px; 
        height: 34px;
        border-radius: 999px;
        border: 1px solid rgba(212, 175, 55, 0.35);
        background: rgba(0, 0, 0, 0.35);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #fff;
        display: flex; 
        align-items: center; 
        justify-content: center;
        z-index: 5;
        transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease;
    }
    .fav-page .btn-remove-favorite:hover {
        transform: scale(1.06);
        background: rgba(0, 0, 0, 0.55);
        border-color: rgba(212, 175, 55, 0.65);
    }
</style>
@endsection

@section('content')
<section class="fav-page" dir="rtl">
    <div class="container">
        
        <!-- [تعليق عربي] الجزء الأول: Header Container -->
        <div class="glass-box">
            <h1 class="text-white mb-2" style="font-size: 28px; font-weight: bold;">مفضلاتي</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none" style="color: rgba(212, 175, 55, 0.8);">الرئيسية</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">المفضلة</li>
                </ol>
            </nav>
        </div>

        @if($posts && $posts->count() > 0)
            <!-- [تعليق عربي] الجزء الثاني: Toolbar Container -->
            <div class="glass-box fav-toolbar">
                <div class="fav-count text-white">
                    <span id="favCountBadge" style="color: #D4AF37; font-weight: bold; font-size: 20px;">{{ $posts->count() }}</span> منتجات مفضلة
                </div>
                <div class="search-form">
                    <input type="text" id="fav_search_bar" placeholder="ابحث في مفضلتك...">
                    <button type="button"><i class="fa-solid fa-search"></i></button>
                </div>
            </div>

            <!-- [تعليق عربي] الجزء الثالث: Content Container -->
            <div class="glass-box">
                <div class="fav-grid">
                    @foreach ($posts as $post)
                        @php
                            $amrwaae = array('%20', ' ');
                            $titel = $post->name;
                            $urlpost = str_replace($amrwaae, '-', $titel);
                            $urlpost = $post->post_id . '-' . $urlpost . '.html';
                        @endphp
                        
                        <div class="product-card-wrapper product-card-col mb-4">
                            <!-- [تعليق عربي] كارت المنتج كربونياً من الرئيسية مع زر الحذف Glass Premium -->
                            <div class="product-card-login-style h-100 d-flex flex-column" style="position: relative;">
                                <button onclick="handleFavRemove({{ $post->post_id }}, this)" class="btn-remove-favorite" title="إزالة من المفضلة">
                                    <i class="fas fa-times"></i>
                                </button>

                                <a href="{{ route('product', $urlpost) }}" class="product-img-wrapper position-relative overflow-hidden">
                                    <img src="{{ url('imgs/posts', $post->img) }}" alt="{{ $post->name }}" class="product-img" loading="lazy" decoding="async">
                                    @if($post->shoo != 1 || $post->is_active != 1)
                                        <div class="badge-overlay">نفذت الكميه</div>
                                    @endif
                                </a>

                                <div class="product-content p-4 d-flex flex-column flex-grow-1">
                                    <h3 class="product-title mb-2 text-center">
                                        <a href="{{ route('product', $urlpost) }}" class="text-decoration-none text-white">
                                            {{ Str::limit($post->name, 35) }}
                                        </a>
                                    </h3>

                                    @if($post->category)
                                        <div class="product-subtitle text-center" style="font-size: 13px; color: #aaa;">
                                            {{ $post->category->name }}
                                        </div>
                                    @endif

                                    @if(!empty($post->ask))
                                        <div class="product-subtitle text-center">
                                            {{ $post->ask }}
                                        </div>
                                    @endif

                                    <div class="price-tag text-center mb-4 mt-2" dir="ltr">
                                        @if($post->old_price)
                                            <span class="old-price">{{ number_format($post->old_price / session('currencie_cost'), 2, '.', '') }}</span>
                                        @endif
                                        <span class="price-amount">{{ number_format($post->le / session('currencie_cost'), 2, '.', '') }}</span> 
                                        <span class="currency">{{ session('currencie_name') }}</span>
                                    </div>

                                    <div class="mt-auto">
                                        <button onclick="addToCart({{ $post->post_id }}, this.closest('.product-card-login-style').querySelector('.product-img'), '{{ route('cart.store') }}')" class="btn-login-style w-100">
                                            <span>اضف السله</span>
                                            <i class="fa-solid fa-cart-shopping ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- [تعليق عربي] Empty State: صندوق زجاجي مميز عند خلو المفضلة -->
            <div class="glass-box text-center py-5">
                <i class="fa-regular fa-heart mb-3" style="font-size: 60px; color: rgba(212, 175, 55, 0.5);"></i>
                <h3 class="text-white mb-3">قائمة المفضلة فارغة حالياً</h3>
                <p class="text-white-50 mb-4">لم تقم بإضافة أي منتجات إلى مفضلتك بعد.</p>
                <a href="{{ url('/') }}" class="btn-login-style d-inline-block px-5 py-2 text-decoration-none">
                    <span>تصفح المنتجات</span>
                </a>
            </div>
        @endif
    </div>
</section>

<script>
    function handleFavRemove(id, btn) {
        if(!confirm('هل تريد حذف المنتج من المفضلة؟')) return;
        $.ajax({
            type: 'POST',
            url: '{{ route('fav.store') }}',
            data: { _token: '{{ csrf_token() }}', post_id: id },
            success: function(data) {
                if(data.success) {
                    $(btn).closest('.product-card-col').fadeOut(300, function() {
                        $(this).remove();
                        if($('.product-card-col').length == 0) location.reload();
                        $("#favnum, #favCountBadge").text(data.count);
                    });
                }
            }
        });
    }

    document.getElementById('fav_search_bar')?.addEventListener('input', function(e) {
        let val = e.target.value.toLowerCase();
        document.querySelectorAll('.product-card-col').forEach(card => {
            let title = card.querySelector('h3').textContent.toLowerCase();
            card.style.display = title.includes(val) ? 'block' : 'none';
        });
    });
</script>

<script src="{{ asset('js/Main/shared/addToCartAnimation.js') }}"></script>
@endsection
